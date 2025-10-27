<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blogs extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(['url','text','form']);
        $this->load->library(['session','pagination']);
    }

    public function index() {
        $data['a'] = "blogs";
        
        // --- Meta
        $data['page_title']       = 'Blogs | Techwise IT Services — Insights, Tips & Industry News';
        $data['meta_description'] = 'Read the latest from Techwise IT Services — software development, mobile apps, cloud, AI and industry insights.';
        $data['canonical_url']    = site_url('blogs'); // strict https + no index.php
        $data['og_title']         = 'Techwise IT Services Blog';
        $data['og_description']   = $data['meta_description'];
        $data['og_image']         = base_url('assets/images/og-default.webp'); // replace with a real blog banner if you have it

        // --- Structured data: Breadcrumbs + Blog (collection)
        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"Blogs","item":"https://techwise.co.in/blogs"}
          ]
        }
        </script>
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Blog",
          "name": "Techwise IT Services Blog",
          "url": "https://techwise.co.in/blogs",
          "publisher": {
            "@type": "Organization",
            "name": "Techwise IT Services",
            "logo": {
              "@type": "ImageObject",
              "url": "https://techwise.co.in/assets/images/logo-bright.webp"
            }
          }
        }
        </script>
        ';

        // --- Filters / Pagination
        $per_page = 9;
        $page     = max(1, (int)$this->input->get('page'));
        $offset   = ($page - 1) * $per_page;

        // Count total
        $this->db->from('blogs')->where('is_published', 1);
        $total = $this->db->count_all_results();

        // Fetch list
        $this->db->select('id, slug, title, image, excerpt, content, published_at, created_at')
                 ->from('blogs')
                 ->where('is_published', 1)
                 ->order_by('id', 'DESC')
                 ->limit($per_page, $offset);
        $data['blogs'] = $this->db->get()->result();

        // Pagination config (matches your <div class="tj-pagination d-flex"><ul>…)
        $config = [
            'base_url' => site_url('blogs'),
            'total_rows' => $total,
            'per_page' => $per_page,
            'page_query_string' => true,
            'query_string_segment' => 'page',
            'reuse_query_string' => true,

            'full_tag_open'  => '<div class="tj-pagination d-flex"><ul>',
            'full_tag_close' => '</ul></div>',

            'first_link' => FALSE,
            'last_link'  => FALSE,

            'prev_link'  => '<i class="tji-arrow-left-long"></i>',
            'prev_tag_open' => '<li>',
            'prev_tag_close'=> '</li>',

            'next_link'  => '<i class="tji-arrow-right-long"></i>',
            'next_tag_open' => '<li>',
            'next_tag_close'=> '</li>',

            'cur_tag_open'  => '<li><span aria-current="page" class="page-numbers current">',
            'cur_tag_close' => '</span></li>',

            'num_tag_open'  => '<li><a class="page-numbers" href="#">',
            'num_tag_close' => '</a></li>',
        ];
        $this->pagination->initialize($config);
        $data['pagination_links'] = $this->pagination->create_links();

        $this->load->view('blogs-list', $data);
    }


    // Optional: single blog detail (route: /blogs/{slug})
    public function detail($slug = null) {
        $data['a'] = "blogs";
        
        if (!$slug) show_404();

        $blog = $this->db->get_where('blogs', ['slug' => $slug, 'is_published' => 1], 1)->row();
        if (!$blog) show_404();

        $data['blog'] = $blog;

        // --- SEO meta ---
        $data['page_title']       = $blog->title . ' | Techwise IT Services';
        $data['meta_description'] = !empty($blog->excerpt)
            ? strip_tags($blog->excerpt)
            : substr(strip_tags($blog->content), 0, 160);
        $data['canonical_url']    = site_url('blogs/' . $blog->slug);
        $data['og_title']         = $blog->title;
        $data['og_description']   = $data['meta_description'];
        $data['og_image']         = !empty($blog->image) ? site_url($blog->image) : base_url('assets/images/og-default.webp');

        // --- Structured Data (Breadcrumb + BlogPosting) ---
        $breadcrumb = [
            '@context' => 'https://schema.org',
            '@type'    => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home',  'item' => base_url()],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blogs', 'item' => site_url('blogs')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $blog->title, 'item' => site_url('blogs/'.$blog->slug)],
            ],
        ];

        // Build BlogPosting schema with safe conditionals
        $blogposting = [
            '@context' => 'https://schema.org',
            '@type'    => 'BlogPosting',
            'headline' => $blog->title,
            'description' => $data['meta_description'],
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $data['canonical_url']],
            'author' => ['@type' => 'Organization', 'name' => 'Techwise IT Services'],
            'publisher' => [
                '@type' => 'Organization',
                'name'  => 'Techwise IT Services',
                'logo'  => ['@type' => 'ImageObject', 'url' => base_url('assets/images/logo.png')]
            ],
        ];

        if (!empty($blog->image)) {
            $blogposting['image'] = [ site_url($blog->image) ];
        }
        if (!empty($blog->published_at)) {
            $blogposting['datePublished'] = date('c', strtotime($blog->published_at));
        }
        if (!empty($blog->updated_at)) {
            $blogposting['dateModified'] = date('c', strtotime($blog->updated_at));
        }

        // Echo both scripts via the header.php slot ($structured_data)
        $data['structured_data'] =
            '<script type="application/ld+json">' .
            json_encode($breadcrumb, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) .
            '</script>' . PHP_EOL .
            '<script type="application/ld+json">' .
            json_encode($blogposting, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) .
            '</script>';

        $this->load->view('blog-detail', $data);
    }

}
