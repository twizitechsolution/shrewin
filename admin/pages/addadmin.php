<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>
<div class="row g-4 mb-4">
    <div class="col-lg-8 mx-auto">
        <div class="glass-card p-4">
            <h5 class="font-outfit mb-4 text-center text-indigo">Create Sub-Admin Account</h5>
            
            <form action="#" id="addAdminForm" method="POST" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="serial" class="form-label text-muted small fw-semibold">SUB-ADMIN USERNAME</label>
                        <input name="serial" id="serial" type="text" placeholder="Enter username" required class="form-control form-glass" />
                    </div>
                    <div class="col-md-6">
                        <label for="maxusers" class="form-label text-muted small fw-semibold">LOGIN PASSWORD</label>
                        <input name="maxusers" id="maxusers" type="password" placeholder="Enter secure password" required class="form-control form-glass" />
                    </div>
                </div>

                <h6 class="font-outfit mt-4 mb-3 text-indigo">Modules Permissions</h6>

                <div class="row g-3">
                    <div class="col-md-4 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="dashboard" name="dashboard" value="1" checked>
                            <label class="form-check-label text-light" for="dashboard">Dashboard Metrics</label>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="wingomanager" name="wingomanager" value="1">
                            <label class="form-check-label text-light" for="wingomanager">Wingo Game Manager</label>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="k3manager" name="k3manager" value="1">
                            <label class="form-check-label text-light" for="k3manager">K3 Game Manager</label>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="d5manager" name="d5manager" value="1">
                            <label class="form-check-label text-light" for="d5manager">5D Game Manager</label>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="finance" name="finance" value="1">
                            <label class="form-check-label text-light" for="finance">Finance Approvals</label>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="managegame" name="managegame" value="1">
                            <label class="form-check-label text-light" for="managegame">Users & Bet Settings</label>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="support" name="support" value="1">
                            <label class="form-check-label text-light" for="support">Support Tickets</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex mt-4 pt-3 border-top border-secondary border-opacity-10">
                    <button type="submit" class="btn btn-indigo flex-grow-1 py-2.5">Add Sub-Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>
