<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Services extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->helper(array('captcha','url'));
        $this->load->library('session');
    }

    function index() {

        $data['a'] = 'services';
        $this->load->view('services');
    }
    
    function angular() { 

        $data['a'] = 'services';
        $data['page_title'] = 'AngularJS Development Services | Techwise IT Services';
        $data['meta_description'] = 'Techwise IT Services offers expert AngularJS development for dynamic, high-performance, and scalable web applications tailored to your business needs.';
        $data['canonical_url'] = base_url('services/angularjs');
        $data['og_title'] = 'AngularJS Development by Techwise IT Services';
        $data['og_description'] = 'Build fast, secure, and feature-rich web applications with our expert AngularJS development services.';

        $data['structured_data'] = '
            <script type="application/ld+json">
            {
              "@context": "https://schema.org",
              "@type": "BreadcrumbList",
              "itemListElement": [
                {
                  "@type": "ListItem",
                  "position": 1,
                  "name": "Home",
                  "item": "https://techwise.co.in/"
                },
                {
                  "@type": "ListItem",
                  "position": 2,
                  "name": "Services",
                  "item": "https://techwise.co.in/services"
                },
                {
                  "@type": "ListItem",
                  "position": 3,
                  "name": "Angular Development",
                  "item": "https://techwise.co.in/services/angular"
                }
              ]
            }
            </script>
            ';

        $this->load->view('angular',$data);
    }

    function react() {

        $data['a'] = 'services';
        $data['page_title'] = 'ReactJS Development Services | Techwise IT Services';
        $data['meta_description'] = 'Techwise IT Services delivers high-performance, scalable, and interactive web applications with expert ReactJS development tailored to your business goals.';
        $data['canonical_url'] = base_url('services/reactjs');
        $data['og_title'] = 'ReactJS Development by Techwise IT Services';
        $data['og_description'] = 'Create dynamic, fast, and user-friendly web applications with our professional ReactJS development services.';

        $data['structured_data'] = '
            <script type="application/ld+json">
            {
              "@context": "https://schema.org",
              "@type": "BreadcrumbList",
              "itemListElement": [
                {
                  "@type": "ListItem",
                  "position": 1,
                  "name": "Home",
                  "item": "https://techwise.co.in/"
                },
                {
                  "@type": "ListItem",
                  "position": 2,
                  "name": "Services",
                  "item": "https://techwise.co.in/services"
                },
                {
                  "@type": "ListItem",
                  "position": 3,
                  "name": "React Development",
                  "item": "https://techwise.co.in/services/react"
                }
              ]
            }
            </script>
            ';


        $this->load->view('react',$data);
    }
    
    function cloud() {

        $data['a'] = 'services';
        $data['page_title'] = 'Cloud Computing Services | Techwise IT Services';
        $data['meta_description'] = 'Empower your business with scalable, secure, and cost-effective cloud computing solutions from Techwise IT Services. From migration to optimization, we’ve got you covered.';
        $data['canonical_url'] = base_url('services/cloud-computing');
        $data['og_title'] = 'Cloud Computing Solutions by Techwise IT Services';
        $data['og_description'] = 'Leverage the power of the cloud with our expert solutions for deployment, migration, and optimization — secure, reliable, and tailored to your needs.';

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context":"https://schema.org",
          "@type":"BreadcrumbList",
          "itemListElement":[
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"Cloud Management","item":"https://techwise.co.in/services/cloud"}
          ]
        }
        </script>
        ';

        $this->load->view('cloud',$data);
    }

    function dotnetdevelopment() {

        $data['a'] = 'services';
        $data['page_title'] = '.NET Development Services | Techwise IT Services';
        $data['meta_description'] = 'Build high-performance, secure, and scalable applications with our expert .NET development services. We deliver tailored solutions for web, desktop, and enterprise needs.';
        $data['canonical_url'] = base_url('services/dotnetdevelopment');
        $data['og_title'] = '.NET Development by Techwise IT Services';
        $data['og_description'] = 'Partner with Techwise for robust and scalable .NET solutions — from custom app development to enterprise-grade integrations.';

        $data['structured_data'] = '
            <script type="application/ld+json">
            {
              "@context": "https://schema.org",
              "@type": "BreadcrumbList",
              "itemListElement": [
                {
                  "@type": "ListItem",
                  "position": 1,
                  "name": "Home",
                  "item": "https://techwise.co.in/"
                },
                {
                  "@type": "ListItem",
                  "position": 2,
                  "name": "Services",
                  "item": "https://techwise.co.in/services"
                },
                {
                  "@type": "ListItem",
                  "position": 3,
                  "name": ".NET Development",
                  "item": "https://techwise.co.in/services/dotnetdevelopment"
                }
              ]
            }
            </script>
            ';

        $this->load->view('dotnet-development',$data);
    }
    
    function hybrid() {

        $data['a'] = 'services';
        $data['page_title'] = 'Hybrid Mobile App Development | Techwise IT Services';
        $data['meta_description'] = 'Develop cross-platform hybrid mobile apps with a single codebase, delivering native-like performance on iOS and Android.';
        $data['canonical_url'] = base_url('services/mobilehybrid');
        $data['og_title'] = 'Hybrid Mobile App Development by Techwise IT Services';
        $data['og_description'] = 'Techwise builds high-quality hybrid mobile apps that combine the efficiency of web technologies with native capabilities.';

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context":"https://schema.org",
          "@type":"BreadcrumbList",
          "itemListElement":[
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"Hybrid Development","item":"https://techwise.co.in/services/hybrid"}
          ]
        }
        </script>
        ';

        $this->load->view('mobile-hybrid',$data);
    }
    
    function mobilenative() {

        $data['a'] = 'services';
        $data['page_title'] = 'Native Mobile App Development | Techwise IT Services';
        $data['meta_description'] = 'Building high-performance native mobile apps for iOS and Android with smooth UX, fast performance, and modern features tailored to your goals.';
        $data['canonical_url'] = base_url('services/mobilenative');
        $data['og_title'] = 'Native Mobile App Development by Techwise IT Services';
        $data['og_description'] = 'Techwise delivers secure, scalable, and feature-rich native mobile apps with top-notch design and performance.';

        $this->load->view('mobile-native',$data);
    }
    
    function phpdevelopment() {

        $data['a'] = 'services';
        $data['page_title'] = 'PHP Development Services | Techwise IT Services';
        $data['meta_description'] = 'Delivering dynamic, secure, and scalable PHP solutions tailored to your business. From custom web apps to complex enterprise systems, we make it happen.';
        $data['canonical_url'] = base_url('services/phpdevelopment');
        $data['og_title'] = 'PHP Development by Techwise IT Services';
        $data['og_description'] = 'Techwise crafts robust PHP applications with clean code, high performance, and seamless scalability.';

        $data['structured_data'] = '
            <script type="application/ld+json">
            {
              "@context": "https://schema.org",
              "@type": "BreadcrumbList",
              "itemListElement": [
                {
                  "@type": "ListItem",
                  "position": 1,
                  "name": "Home",
                  "item": "https://techwise.co.in/"
                },
                {
                  "@type": "ListItem",
                  "position": 2,
                  "name": "Services",
                  "item": "https://techwise.co.in/services"
                },
                {
                  "@type": "ListItem",
                  "position": 3,
                  "name": "PHP Development",
                  "item": "https://techwise.co.in/services/phpdevelopment"
                }
              ]
            }
            </script>
            ';

        $this->load->view('php-development',$data);
    }
    
    function webdesign() {

        $data['a'] = 'services';
        $data['page_title'] = 'Web Design Services | Techwise IT Services';
        $data['meta_description'] = 'Craft visually stunning and user-friendly websites with Techwise IT Services. We focus on design that engages and converts.';
        $data['canonical_url'] = base_url('services/webdesign');
        $data['og_title'] = 'Web Design Services by Techwise IT Services';
        $data['og_description'] = 'Transform your online presence with our professional web design services tailored to your business goals.';

        $this->load->view('web-design',$data);
    }
   
    function uiux() {

        $data['a'] = 'services';
        $data['page_title'] = 'UI/UX Design Services | Techwise IT Services';
        $data['meta_description'] = 'Deliver exceptional user experiences with our UI/UX design expertise. We create intuitive, engaging, and impactful interfaces.';
        $data['canonical_url'] = base_url('services/uiux');
        $data['og_title'] = 'UI/UX Design Services by Techwise IT Services';
        $data['og_description'] = 'Techwise crafts user-focused designs that blend aesthetics and functionality for maximum engagement.';

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context":"https://schema.org",
          "@type":"BreadcrumbList",
          "itemListElement":[
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"UI/UX","item":"https://techwise.co.in/services/uiux"}
          ]
        }
        </script>
        ';

        $this->load->view('uiux',$data);
    }


    function android() {

        $data['a'] = 'services';

        $data['page_title'] = 'Android App Development | Techwise IT Services';
        $data['meta_description'] = 'Build high-performance Android apps with Techwise IT Services. From concept to launch, we deliver scalable mobile solutions.';
        $data['canonical_url'] = base_url('services/android');
        $data['og_title'] = 'Android App Development by Techwise IT Services';
        $data['og_description'] = 'We create feature-rich, secure, and scalable Android applications tailored to your business needs.';

        $data['structured_data'] = '
            <script type="application/ld+json">
            {
              "@context": "https://schema.org",
              "@type": "BreadcrumbList",
              "itemListElement": [
                {
                  "@type": "ListItem",
                  "position": 1,
                  "name": "Home",
                  "item": "https://techwise.co.in/"
                },
                {
                  "@type": "ListItem",
                  "position": 2,
                  "name": "Services",
                  "item": "https://techwise.co.in/services"
                },
                {
                  "@type": "ListItem",
                  "position": 3,
                  "name": "Android Development",
                  "item": "https://techwise.co.in/services/android"
                }
              ]
            }
            </script>
            ';

        $this->load->view('android',$data);
    }

    function iOS() {

        $data['a'] = 'services';
        
        $data['page_title'] = 'iOS App Development | Techwise IT Services';
        $data['meta_description'] = 'Design and develop innovative iOS apps that deliver exceptional performance and user experiences on Apple devices.';
        $data['canonical_url'] = base_url('services/iOS');
        $data['og_title'] = 'iOS App Development by Techwise IT Services';
        $data['og_description'] = 'We build secure, intuitive, and high-quality iOS applications that engage users and drive growth.';

        $data['structured_data'] = '
            <script type="application/ld+json">
            {
              "@context": "https://schema.org",
              "@type": "BreadcrumbList",
              "itemListElement": [
                {
                  "@type": "ListItem",
                  "position": 1,
                  "name": "Home",
                  "item": "https://techwise.co.in/"
                },
                {
                  "@type": "ListItem",
                  "position": 2,
                  "name": "Services",
                  "item": "https://techwise.co.in/services"
                },
                {
                  "@type": "ListItem",
                  "position": 3,
                  "name": "iOS Development",
                  "item": "https://techwise.co.in/services/iOS"
                }
              ]
            }
            </script>
            ';

        $this->load->view('ios',$data);
    }

    function flutter() {

        $data['a'] = 'services';

        $data['page_title'] = 'Flutter App Development | Techwise IT Services';
        $data['meta_description'] = 'Leverage Flutter to build high-quality cross-platform apps with a single codebase for iOS and Android.';
        $data['canonical_url'] = base_url('services/flutter');
        $data['og_title'] = 'Flutter App Development by Techwise IT Services';
        $data['og_description'] = 'Techwise delivers fast, beautiful, and native-like cross-platform mobile applications using Flutter.';

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context":"https://schema.org",
          "@type":"BreadcrumbList",
          "itemListElement":[
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"Flutter Development","item":"https://techwise.co.in/services/flutter"}
          ]
        }
        </script>
        ';

        $this->load->view('flutter',$data);
    }

    function seoservices() {
        
        $data['a'] = 'services';

        $data['page_title'] = 'SEO Development | Techwise IT Services';
        $data['meta_description'] = 'Boost your online visibility with our SEO Development services, combining technical SEO, content strategy, and performance optimization.';
        $data['canonical_url'] = base_url('services/seo-development');
        $data['og_title'] = 'SEO Development by Techwise IT Services';
        $data['og_description'] = 'Techwise delivers measurable SEO improvements through technical audits, content optimization, and growth-focused strategies.';

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context":"https://schema.org",
          "@type":"BreadcrumbList",
          "itemListElement":[
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"SEO Services","item":"https://techwise.co.in/services/seoservices"}
          ]
        }
        </script>
        ';

        $this->load->view('seoservices', $data);
    }

    function brandingandmarketing() {
        
        $data['a'] = 'services';

        $data['page_title'] = 'Branding & Marketing | Techwise IT Services';
        $data['meta_description'] = 'Build a powerful brand identity and engage your audience with Techwise’s expert Branding & Marketing solutions.';
        $data['canonical_url'] = base_url('services/branding-and-marketing');
        $data['og_title'] = 'Branding & Marketing by Techwise IT Services';
        $data['og_description'] = 'From strategy to execution, Techwise helps you create memorable brands and impactful marketing campaigns.';

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context":"https://schema.org",
          "@type":"BreadcrumbList",
          "itemListElement":[
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"Branding And Marketing","item":"https://techwise.co.in/services/brandingandmarketing"}
          ]
        }
        </script>
        ';

        $this->load->view('marketing', $data);    
    }

    
}


/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */