<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>
<div class="row g-4 mb-4">
    <!-- Generate Gift Codes Form -->
    <div class="col-lg-5">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4">Generate Gift Codes</h5>
            <form action="#" id="giftcodeForm" method="POST" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                
                <div class="mb-3">
                    <label for="maxserials" class="form-label text-muted small fw-semibold">NUMBER OF CODES (MAX 50)</label>
                    <input name="maxserials" id="maxserials" type="number" min="1" max="50" placeholder="e.g. 5" required class="form-control form-glass" />
                </div>
                <div class="mb-3">
                    <label for="maxusers" class="form-label text-muted small fw-semibold">MAX REDEMPTIONS PER CODE</label>
                    <input name="maxusers" id="maxusers" type="number" min="1" placeholder="e.g. 1" required class="form-control form-glass" />
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label text-muted small fw-semibold">GIFT AMOUNT / VALUE (₹)</label>
                    <input name="price" id="price" type="number" min="1" placeholder="e.g. 100" required class="form-control form-glass" />
                </div>
                <div class="mb-3">
                    <label for="remark" class="form-label text-muted small fw-semibold">GIFT CODE REMARK / NOTE</label>
                    <input name="remark" id="remark" type="text" placeholder="e.g. Telegram Promo" required class="form-control form-glass" />
                </div>
                
                <div class="d-flex mt-4">
                    <button type="submit" class="btn btn-indigo flex-grow-1 py-2.5">Generate Codes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- History / List Section -->
    <div class="col-lg-7">
        <div class="glass-card p-4 h-100">
            <h5 class="font-outfit mb-4">Generated Codes History</h5>
            
            <div class="table-responsive">
                <table class="table custom-table text-light align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>Gift Code</th>
                            <th>Max Users</th>
                            <th>Value</th>
                            <th>Remark</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $historyResult->fetch()): ?>
                            <tr>
                                <td><code class="text-indigo"><?php echo xss_escape($row['enserie']); ?></code></td>
                                <td><?php echo intval($row['utilisateurmax']); ?></td>
                                <td class="text-success fw-bold">₹<?php echo money_format_safe($row['prix']); ?></td>
                                <td><small class="text-muted"><?php echo xss_escape($row['remark']); ?></small></td>
                                <td><small class="text-muted"><?php echo xss_escape($row['creerunrendezvous']); ?></small></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteGiftCode('<?php echo xss_escape($row['enserie']); ?>')">Delete</button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Grid -->
            <?php if ($totalPages > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination pagination-sm justify-content-end">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal for Newly Generated Serials -->
<div class="modal fade" id="generatedSerialsModal" tabindex="-1" aria-labelledby="generatedSerialsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content bg-dark border border-secondary border-opacity-15 text-light" style="border-radius: 12px; backdrop-filter: blur(16px);">
            <div class="modal-header border-bottom border-secondary border-opacity-10">
                <h5 class="modal-title font-outfit text-indigo" id="generatedSerialsModalLabel">Generated Codes</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <p class="small text-muted">The following gift codes were generated successfully:</p>
                <div class="bg-black bg-opacity-20 p-3 rounded mb-3" style="max-height: 200px; overflow-y: auto;">
                    <ul id="generatedSerialList" class="list-unstyled m-0 text-indigo font-monospace small"></ul>
                </div>
                <button id="copyButton" class="btn btn-success w-100 py-2">Copy All to Clipboard</button>
            </div>
            <div class="modal-footer border-top border-secondary border-opacity-10">
                <button type="button" class="btn btn-secondary py-2 w-100" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" action="" class="d-none">
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    <input type="hidden" name="delete_serial" id="deleteSerialInput">
</form>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        <?php if (isset($generatedSerialsJson)): ?>
            let generatedSerials = <?php echo $generatedSerialsJson; ?>;
            let serialList = document.getElementById('generatedSerialList');
            generatedSerials.forEach(function(serial) {
                let listItem = document.createElement('li');
                listItem.textContent = serial;
                serialList.appendChild(listItem);
            });
            var myModal = new bootstrap.Modal(document.getElementById('generatedSerialsModal'));
            myModal.show();
        <?php endif; ?>

        // Copy Gift Codes to Clipboard
        document.getElementById("copyButton")?.addEventListener("click", function() {
            let serialsText = '';
            document.querySelectorAll('#generatedSerialList li').forEach(function(li) {
                serialsText += li.textContent + '\n';
            });

            navigator.clipboard.writeText(serialsText).then(function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: 'Serials copied to clipboard.',
                    showConfirmButton: false,
                    timer: 1500
                });
            }, function(err) {
                Swal.fire('Failed to copy', 'Please manually select and copy codes.', 'error');
            });
        });
    });

    function deleteGiftCode(code) {
        Swal.fire({
            title: 'Delete Gift Code?',
            text: "Are you sure you want to permanently delete code: " + code + "?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteSerialInput').value = code;
                document.getElementById('deleteForm').submit();
            }
        });
    }
</script>
