function get_signature(array $params, string $secretKey): string {
    $filteredParams = array_filter($params, function($value) {
        return $value !== '' && $value !== null;
    });

    ksort($filteredParams);
    
    $stringA = http_build_query($filteredParams, '', '&', PHP_QUERY_RFC3986);
    
    $stringB = $stringA . '&key=' . $secretKey;
    
    return strtolower(md5($stringB));
}