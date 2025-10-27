<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contactus extends CI_Controller {
     
    function __construct() {

        parent::__construct();
        $this->load->library(array('session','common_snippets'));
        $this->load->helper(array('form','url'));
        $this->load->model('tabledata');
    }
   
    private $turnstile_secret = '0x4AAAAAABszi-vMwU-y17bTNrqQ-3wE4k4'; // Replace with your real secret key

    public function index() {

        $data['a'] = "about";
        $data['page_title'] = 'Contact Us | Techwise IT Services';
        $data['meta_description'] = 'Connect with Techwise IT Services for project inquiries, partnerships, or support. Our team is ready to help you achieve your digital goals.';
        $data['canonical_url'] = base_url('contactus');
        $data['og_title'] = 'Contact Techwise IT Services';
        $data['og_description'] = 'Have questions or project ideas? Get in touch with Techwise IT Services today and let’s make them happen.';

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"Contact","item":"https://techwise.co.in/contactus"}
          ]
        }
        </script>
        ';

        $this->load->view('contact-us',$data);
    }

    public function contact_form1() {

       if ($this->input->post()) {
            // Turnstile token check
            $token = $this->input->post('cf-turnstile-response');
            $remoteip = $this->input->ip_address();

            if (!$token || !$this->verify_turnstile($token, $remoteip)) {
                $this->session->set_flashdata('message_error', 'Human check failed. Please try again.');
                redirect(BASE_URL().'contactus'); exit();
            }

            // Continue with DB and email
            $collection[] = array(
                'name'     => $this->input->post('name'),
                'ph_no'    => $this->input->post('phone'),
                'email_id' => $this->input->post('email'),
                'subject'  => $this->input->post('subject'),
                'message'  => $this->input->post('message')
            );

            $id = $this->tabledata->insertTableData($collection, "contact");

            $to = $this->input->post('email');

            $message = '
            <html>
            <head><title>Welcome to Techwise IT Services</title></head>
            <body>
              <p>Thank you for contacting us.</p>
              <p>Our team will reach out to you shortly.</p>
            </body>
            </html>';

            $email_config = [
              'protocol'     => 'smtp',
              'smtp_host'    => 'mail.techwise.co.in',
              'smtp_port'    => 587,
              'smtp_user'    => 'office@techwise.co.in', // 👈 FULL email, not the host
              'smtp_pass'    => 'Sili@tech',  // 👈 mailbox/app password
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

            // Many hosts require From = authenticated user
            $this->email->from('office@techwise.co.in', 'Techwise IT Services');
            $this->email->to($to);
            // Optional: have replies come back to office@
            $this->email->reply_to('office@techwise.co.in', 'Techwise IT Services');

            $this->email->subject('Thank you for reaching out to us.');
            $this->email->message($message);

            if (!$this->email->send()) {
                echo "<pre>".$this->email->print_debugger(['headers','subject','body'])."</pre>";
            } else {
                log_message('info', 'Mail sent to: '.$to);
            }


            $this->session->set_flashdata('message_success', 'Your form has been submitted. Our team will get to you as soon as possible.');
            redirect(BASE_URL().'contactus');
        }
                  
    }

    public function contact_form() {
        if ($this->input->post()) {
            $isAjax   = $this->input->is_ajax_request();
            $token    = $this->input->post('cf-turnstile-response');
            $remoteip = $this->input->ip_address();

            // IMPORTANT: verify_turnstile() should return true/false
            if (!$token || !$this->verify_turnstile($token, $remoteip)) {
                $msg = 'Human check failed. Please try again.';
                if ($isAjax) {
                    return $this->output->set_content_type('application/json')
                        ->set_output(json_encode(['success' => false, 'message' => $msg]));
                }
                $this->session->set_flashdata('message_error', $msg);
                return redirect(base_url('contactus#contact-form'));
            }

            // Save to DB
            $collection[] = [
                'name'     => $this->input->post('name'),
                'ph_no'    => $this->input->post('phone'),
                'email_id' => $this->input->post('email'),
                'subject'  => $this->input->post('subject'),
                'message'  => $this->input->post('message')
            ];
            $id = $this->tabledata->insertTableData($collection, "contact");

            // Send email (keep your existing config)
            $email_config = [
              'protocol'     => 'smtp',
              'smtp_host'    => 'mail.techwise.co.in',
              'smtp_port'    => 587,
              'smtp_user'    => 'office@techwise.co.in', // 👈 FULL email, not the host
              'smtp_pass'    => 'Sili@tech',  // 👈 mailbox/app password
              'smtp_crypto'  => 'tls',
              'mailtype'     => 'html',
              'charset'      => 'utf-8',
              'newline'      => "\r\n",
              'crlf'         => "\r\n",
              'validate'     => true,
              'smtp_timeout' => 15,
            ];
            $to = $this->input->post('email');
            $message = '...'; // (keep your HTML message)

            $this->load->library('email', $email_config);   // keep your existing $email_config
            $this->email->set_newline("\r\n");
            $this->email->set_crlf("\r\n");
            $this->email->from('office@techwise.co.in', 'Techwise IT Services');
            $this->email->to($to);
            $this->email->reply_to('office@techwise.co.in', 'Techwise IT Services');
            $this->email->subject('Thank you for reaching out to us.');
            $this->email->message($message);

            $mail_sent = $this->email->send();

            $okMsg = $mail_sent
                ? 'Your form has been submitted and a confirmation email has been sent to you.'
                : 'Your form has been submitted. (Email sending is currently unavailable.)';

            if ($isAjax) {
                return $this->output->set_content_type('application/json')
                    ->set_output(json_encode([
                        'success'   => true,
                        'message'   => $okMsg,
                        'mail_sent' => (bool) $mail_sent
                    ]));
            }

            $this->session->set_flashdata('message_success', $okMsg);
            return redirect(base_url('contactus#contact-form'));
        }
    }



    private function verify_turnstile1($token, $remoteip) {
        $postData = http_build_query([
            'secret'   => $this->turnstile_secret,
            'response' => $token,
            'remoteip' => $remoteip,
        ]);

        $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt_array($ch, [
            CURLOPT_POST            => true,
            CURLOPT_RETURNTRANSFER  => true,
            CURLOPT_HTTPHEADER      => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_POSTFIELDS      => $postData,
            CURLOPT_TIMEOUT         => 10,
        ]);

        $res = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err || !$res) {
            return ['success' => false, 'error-codes' => ['request_error']];
        }

        $data = json_decode($res, true);
        return [
            'success' => !empty($data['success']),
            'error-codes' => $data['error-codes'] ?? [],
        ];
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

    public function request_callback() {
        $email    = $this->input->post('email', TRUE);
        $token    = $this->input->post('cf-turnstile-response');
        $remoteip = $this->input->ip_address();
        $isAjax   = $this->input->is_ajax_request();

        // 1) Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $msg = 'Invalid email address.';
            if ($isAjax) {
                return $this->output->set_status_header(400)
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['success' => false, 'message' => $msg]));
            }
            $this->session->set_flashdata('message_error', $msg);
            return redirect($_SERVER['HTTP_REFERER']);
        }

        // 2) Human check (verify_turnstile() must return true/false)
        if (!$token || !$this->verify_turnstile($token, $remoteip)) {
            $msg = 'Human check failed. Try again.';
            if ($isAjax) {
                return $this->output->set_status_header(403)
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['success' => false, 'message' => $msg]));
            }
            $this->session->set_flashdata('message_error', $msg);
            return redirect($_SERVER['HTTP_REFERER']);
        }

        // 3) Email content
        $message = "
        <html><body>
          <p>New callback request received.</p>
          <p><strong>Email:</strong> {$email}</p>
        </body></html>";

        // 4) SMTP config (same as yours)
        $config = [
            'protocol'     => 'smtp',
            'smtp_host'    => 'mail.techwise.co.in',
            'smtp_port'    => 587,
            'smtp_user'    => 'office@techwise.co.in',
            'smtp_pass'    => 'Sili@tech',
            'smtp_crypto'  => 'tls',
            'mailtype'     => 'html',
            'charset'      => 'utf-8',
            'newline'      => "\r\n",
            'crlf'         => "\r\n",
            'validate'     => true,
            'smtp_timeout' => 15,
        ];

        $this->load->library('email', $config);
        $this->email->from('office@techwise.co.in', 'Techwise Website');
        $this->email->to('dygandhi27@gmail.com');
        $this->email->subject('Callback Request (Footer)');
        $this->email->message($message);

        $sent = $this->email->send();

        $okMsg = $sent
            ? 'Request received! We’ll contact you shortly.'
            : 'Request received. (Email could not be sent at the moment.)';

        // 5) AJAX JSON response
        if ($isAjax) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode([
                    'success'   => true,
                    'message'   => $okMsg,
                    'mail_sent' => (bool)$sent
                ]));
        }

        // 6) Non‑AJAX fallback
        $this->session->set_flashdata('message_success', $okMsg);
        return redirect($_SERVER['HTTP_REFERER']);
    }

 
}
