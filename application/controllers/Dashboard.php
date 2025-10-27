<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->helper(array('captcha','url'));
        $this->load->library(array('session','email'));
        $this->load->model('tabledata');
    }

    private $turnstile_secret = '0x4AAAAAABszi-vMwU-y17bTNrqQ-3wE4k4'; // Replace with your real secret key

    function index() {
        $data['a'] = 'home';

        $data['page_title']        = 'Techwise IT Services — Web, Mobile, Cloud & AI Development';
        $data['meta_description']  = 'Techwise builds high‑performance web, mobile, cloud and AI solutions. 10+ years, 100+ projects across 12+ countries. Let’s turn your idea into a product.';
        $data['canonical_url']     = 'https://techwise.co.in/'; // strict canonical (https, no www, no index.php)
        $data['og_title']          = $data['page_title'];
        $data['og_description']    = $data['meta_description'];
        $data['og_image']          = base_url('assets/images/og-default.webp'); // swap to a real hero/banner if you have one

        // Home doesn’t need breadcrumbs. Use Organization + Website schema.
        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Organization",
          "name": "Techwise IT Services",
          "url": "https://techwise.co.in",
          "logo": "https://techwise.co.in/assets/images/logo-bright.webp",
          "contactPoint": [{
            "@type": "ContactPoint",
            "contactType": "customer support",
            "url": "https://techwise.co.in/contactus"
          }],
          "sameAs": [
            "https://www.facebook.com/techwiseitservices/",
            "https://www.linkedin.com/company/techwise-i-t",
            "https://github.com/techwisecode"
          ]
        }
        </script>
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "WebSite",
          "name": "Techwise IT Services",
          "url": "https://techwise.co.in"
        }
        </script>
        ';

        $this->load->view('home');
    }

    public function contact_submit() {
        if ($this->input->post()) {
            // 1) Robust AJAX detection
            $isAjax   = $this->input->is_ajax_request()
                      || strtolower($this->input->server('HTTP_X_REQUESTED_WITH') ?? '') === 'fetch';

            // 2) Collect & validate (basic)
            $name    = trim($this->input->post('name', TRUE));
            $email   = trim($this->input->post('email', TRUE));
            $phone   = trim($this->input->post('phone', TRUE));
            $subject = trim($this->input->post('subject', TRUE));
            $message = trim($this->input->post('message', TRUE));

            if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$phone || !$subject || !$message) {
                $msg = 'Please fill all required fields correctly.';
                if ($isAjax) {
                    return $this->output->set_content_type('application/json')
                        ->set_status_header(400)
                        ->set_output(json_encode(['success' => false, 'message' => $msg]));
                }
                $this->session->set_flashdata('message_error', $msg);
                $back = $_SERVER['HTTP_REFERER'] ?? base_url();
                return redirect($back . '#contact-form');
            }

            // 3) Turnstile
            $token    = $this->input->post('cf-turnstile-response');
            $remoteip = $this->input->ip_address();
            if (!$token || !$this->verify_turnstile($token, $remoteip)) {
                $msg = 'Human check failed. Please try again.';
                if ($isAjax) {
                    return $this->output->set_content_type('application/json')
                        ->set_status_header(400)
                        ->set_output(json_encode(['success' => false, 'message' => $msg]));
                }
                $this->session->set_flashdata('message_error', $msg);
                $back = $_SERVER['HTTP_REFERER'] ?? base_url();
                return redirect($back . '#contact-form');
            }

            // 4) Save to DB
            $row = [
                'name'     => $name,
                'ph_no'    => $phone,
                'email_id' => $email,
                'subject'  => $subject,
                'message'  => $message
            ];
            // If insertTableData expects a single row, pass $row; if it expects an array of rows, pass [$row]
            $id = $this->tabledata->insertTableData($row, "contact");

            // 5) Email config (recommend moving creds to config/email.php or .env)
            $email_config = [
              'protocol'     => 'smtp',
              'smtp_host'    => 'mail.techwise.co.in',
              'smtp_port'    => 587,
              'smtp_user'    => 'office@techwise.co.in',
              'smtp_pass'    => 'Sili@tech', // ← move to config/env
              'smtp_crypto'  => 'tls',
              'mailtype'     => 'html',
              'charset'      => 'utf-8',
              'newline'      => "\r\n",
              'crlf'         => "\r\n",
              'validate'     => true,
              'smtp_timeout' => 15,
            ];
            $this->load->library('email', $email_config);
            $this->email->set_newline("\r\n");
            $this->email->set_crlf("\r\n");

            // 5a) Send confirmation to user
            $toUser  = $email;
            $messageHtmlToUser = '...'; // your HTML
            $this->email->from('office@techwise.co.in', 'Techwise IT Services');
            $this->email->to($toUser);
            $this->email->reply_to('office@techwise.co.in', 'Techwise IT Services');
            $this->email->subject('Thank you for reaching out to us.');
            $this->email->message($messageHtmlToUser);
            $mail_sent_user = $this->email->send(false);

            // 5b) (Optional) Notify your team inbox
            $this->email->clear(true);
            $this->email->from('office@techwise.co.in', 'Website Contact');
            $this->email->to('office@techwise.co.in'); // internal inbox
            $this->email->subject('[Contact] ' . $subject);
            $this->email->message("
                <html><body>
                  <h3>New Contact Submission (ID: {$id})</h3>
                  <p><strong>Name:</strong> " . html_escape($name) . "</p>
                  <p><strong>Email:</strong> " . html_escape($email) . "</p>
                  <p><strong>Phone:</strong> " . html_escape($phone) . "</p>
                  <p><strong>Subject:</strong> " . html_escape($subject) . "</p>
                  <p><strong>Message:</strong><br>" . nl2br(html_escape($message)) . "</p>
                  <hr><small>IP: {$remoteip}</small>
                </body></html>
            ");
            $mail_sent_admin = $this->email->send(false);

            $okMsg = 'Your form has been submitted'
                   . ($mail_sent_user ? ' and a confirmation email has been sent to you.' : '. (Email sending is currently unavailable.)');

            if ($isAjax) {
                return $this->output->set_content_type('application/json')
                    ->set_status_header(200)
                    ->set_output(json_encode([
                        'success'        => true,
                        'message'        => $okMsg,
                        'mail_sent_user' => (bool)$mail_sent_user,
                        'mail_sent_admin'=> (bool)$mail_sent_admin,
                    ]));
            }

            $this->session->set_flashdata('message_success', $okMsg);
            $back = $_SERVER['HTTP_REFERER'] ?? base_url();
            return redirect($back . '#contact-form');
        }

    }

    private function respond($is_ajax, $ok, $message) {
        if ($is_ajax) {
            return $this->output->set_content_type('application/json')
                ->set_status_header($ok ? 200 : 400)
                ->set_output(json_encode(['ok' => $ok, 'message' => $message]));
        }
        $this->session->set_flashdata($ok ? 'message_success' : 'message_error', $message);
        $back = $_SERVER['HTTP_REFERER'] ?? base_url();
        redirect($back);
    }

    private function verify_turnstile($token, $remoteip) {
        if (empty($token)) return false;

        $postData = http_build_query([
            'secret'   => $this->turnstile_secret,
            'response' => $token,
            'remoteip' => $remoteip,
        ]);

        $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_POSTFIELDS     => $postData,
            CURLOPT_TIMEOUT        => 10,
        ]);

        $res = curl_exec($ch);
        curl_close($ch);

        if (!$res) return false;

        $data = json_decode($res, true);
        return !empty($data['success']);
    }


}