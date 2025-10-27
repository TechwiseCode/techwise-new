<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Sitemap extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->database();
        // XML content type
        $this->output->set_content_type('application/xml; charset=UTF-8');
        // Cache for 1 day (tune as you like)
        $this->output->set_header('Cache-Control: public, max-age=86400');
    }

    /**
     * Main sitemap: /sitemap.xml
     * Builds core/static URLs + dynamic blogs (published only).
     */
    public function index() {
        $base = rtrim(site_url(), '/');

        // 1) Core menu pages (from your menu.php)
        $urls = [
            ['loc' => $base . '/', 'priority' => '1.0'],
            ['loc' => $base . '/about', 'priority' => '0.8'],
            ['loc' => $base . '/careers', 'priority' => '0.7'],
            ['loc' => $base . '/blogs', 'priority' => '0.7'],
            ['loc' => $base . '/contactus', 'priority' => '0.6'],
            ['loc' => $base . '/clientlogin', 'priority' => '0.4'],

            // Services
            ['loc' => $base . '/services/angular', 'priority' => '0.8'],
            ['loc' => $base . '/services/phpdevelopment', 'priority' => '0.7'],
            ['loc' => $base . '/services/dotnetdevelopment', 'priority' => '0.7'],
            ['loc' => $base . '/services/react', 'priority' => '0.7'],
            ['loc' => $base . '/services/android', 'priority' => '0.7'],
            ['loc' => $base . '/services/iOS', 'priority' => '0.7'],
            ['loc' => $base . '/services/hybrid', 'priority' => '0.7'],
            ['loc' => $base . '/services/flutter', 'priority' => '0.7'],
            ['loc' => $base . '/services/uiux', 'priority' => '0.7'],
            ['loc' => $base . '/services/cloud', 'priority' => '0.7'],
            ['loc' => $base . '/services/seoservices', 'priority' => '0.7'],
            ['loc' => $base . '/services/brandingandmarketing', 'priority' => '0.7'],
        ];

        // 2) Dynamic: Blogs (using your blogs table structure from memory)
        // fields: id, slug, image, excerpt, content, is_published, published_at, created_at, updated_at
        $blog_rows = $this->db->select('slug, is_published, COALESCE(updated_at, published_at, created_at) AS lastmod', false)
                              ->from('blogs')
                              ->where('is_published', 1)
                              ->order_by('published_at', 'DESC')
                              ->get()
                              ->result_array();

        foreach ($blog_rows as $b) {
            $urls[] = [
                'loc'      => $base . '/blogs/' . $b['slug'],
                'lastmod'  => !empty($b['lastmod']) ? date('c', strtotime($b['lastmod'])) : null,
                'priority' => '0.6'
            ];
        }

        // 3) (Optional) Dynamic: Job posts — uncomment & adapt if/when you have a jobs table
        /*
        $jobs = $this->db->select('slug, updated_at')
                         ->from('jobs')
                         ->where('is_active', 1)
                         ->get()->result_array();
        foreach ($jobs as $j) {
            $urls[] = [
                'loc'      => $base . '/careers/' . $j['slug'],
                'lastmod'  => !empty($j['updated_at']) ? date('c', strtotime($j['updated_at'])) : null,
                'priority' => '0.6'
            ];
        }
        */

        // Build XML (DOMDocument is safe for escaping)
        $xml = new DOMDocument('1.0', 'UTF-8');
        $xml->formatOutput = true;
        $urlset = $xml->createElement('urlset');
        $urlset->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $xml->appendChild($urlset);

        foreach ($urls as $u) {
            $url = $xml->createElement('url');

            $loc = $xml->createElement('loc', htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8'));
            $url->appendChild($loc);

            if (!empty($u['lastmod'])) {
                // W3C Datetime (ISO 8601): 2025-08-21T12:30:00+05:30
                $url->appendChild($xml->createElement('lastmod', $u['lastmod']));
            }

            if (!empty($u['priority'])) {
                $url->appendChild($xml->createElement('priority', $u['priority']));
            }

            $urlset->appendChild($url);
        }

        $this->output->set_output($xml->saveXML());
    }

    /**
     * Optional: Sitemap Index if you later split into multiple files.
     * Map /sitemap-index.xml -> lists child sitemaps (e.g., pages, blogs, jobs).
     */
    public function indexmap() {
        $base = rtrim(site_url(), '/');
        $xml = new DOMDocument('1.0', 'UTF-8');
        $xml->formatOutput = true;

        $sitemapindex = $xml->createElement('sitemapindex');
        $sitemapindex->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $xml->appendChild($sitemapindex);

        // Example children
        $children = [
            $base . '/sitemap.xml',            // main
            // $base . '/sitemap-blogs.xml',   // if you create a dedicated method
            // $base . '/sitemap-jobs.xml',
        ];

        foreach ($children as $child) {
            $sm = $xml->createElement('sitemap');
            $sm->appendChild($xml->createElement('loc', htmlspecialchars($child, ENT_XML1, 'UTF-8')));
            $sm->appendChild($xml->createElement('lastmod', date('c')));
            $sitemapindex->appendChild($sm);
        }

        $this->output->set_output($xml->saveXML());
    }
}
