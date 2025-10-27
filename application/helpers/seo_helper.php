<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('render_breadcrumb_jsonld')) {
    /**
     * @param array $items Each item: ['name' => 'Title', 'item' => 'https://example.com/path'] 
     *                     'item' is optional for intermediate labels without a URL.
     */
    function render_breadcrumb_jsonld(array $items) {
        $list = [];
        $pos  = 1;
        foreach ($items as $it) {
            $entry = [
                '@type'    => 'ListItem',
                'position' => $pos++,
                'name'     => $it['name'],
            ];
            if (!empty($it['item'])) $entry['item'] = $it['item'];
            $list[] = $entry;
        }
        $data = [
            '@context'       => 'https://schema.org',
            '@type'          => 'BreadcrumbList',
            'itemListElement'=> $list,
        ];
        echo '<script type="application/ld+json">'.json_encode($data, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE).'</script>' . PHP_EOL;
    }
}
