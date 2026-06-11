<?php defined('BASEPATH') or exit('No direct script access allowed');

class Contact extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('website/Contact_model', 'contact_model');
        $this->load->library(['form_validation', 'email']);
        $this->load->helper(['url', 'security']);
    }

    public function index()
    {
        // If you already load contact-us page elsewhere, keep your existing method.
        // This is only if you want to load the contact view from here.
        $data['domain_title'] = 'Contact - NRS Parking';
        $this->load->view('website/contact_us', $data);
    }

    /**
     * POST (AJAX): Save message + send email
     * Returns plain text response (works with your current jQuery)
     */
    public function submit()
    {
        if (!$this->input->is_ajax_request()) {
            show_error('No direct access allowed', 403);
        }

        // Your form uses textarea name="massage" (typo), so keep it same
        $this->form_validation->set_rules('name', 'Name', 'trim|required|min_length[2]|max_length[150]|xss_clean');
        $this->form_validation->set_rules('phone', 'Phone', 'trim|required|max_length[15]|xss_clean');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[190]|xss_clean');
        $this->form_validation->set_rules('massage', 'Message', 'trim|required|min_length[5]|max_length[5000]|xss_clean');

        if ($this->form_validation->run() === FALSE) {
            $msg = strip_tags(validation_errors());
            $msg = preg_replace("/\s+/", " ", $msg);

            $this->output
                ->set_status_header(422)
                ->set_content_type('text/plain')
                ->set_output($msg ?: 'Please fill all required fields.');
            return;
        }

        $name    = trim($this->input->post('name', TRUE));
        $phone    = trim($this->input->post('phone', TRUE));
        $email   = strtolower(trim($this->input->post('email', TRUE)));
        $message = trim($this->input->post('massage', TRUE));

        // Save to DB
        $insert_id = $this->contact_model->insert_message([
            'name'       => $name,
            'phone'      => $phone,
            'email'      => $email,
            'message'    => $message,
            'ip_address' => $this->input->ip_address(),
            'user_agent' => substr((string) $this->input->user_agent(), 0, 255),
            'created_at' => date('Y-m-d H:i:s'),
            'status'     => 0,
        ]);

        if (!$insert_id) {
            $this->output
                ->set_status_header(500)
                ->set_content_type('text/plain')
                ->set_output('Oops! Could not save your message. Please try again.');
            return;
        }

        // Send email (admin + optional customer confirmation)
        $sent = $this->_send_contact_email($insert_id, $name, $phone, $email, $message);

        if (!$sent) {
            // Message saved, email failed
            $this->output
                ->set_status_header(200)
                ->set_content_type('text/plain')
                ->set_output('Message saved, but email could not be sent. Our team will contact you soon.');
            return;
        }

        $this->output
            ->set_status_header(200)
            ->set_content_type('text/plain')
            ->set_output('Thanks! Your message has been sent successfully.');
    }

    private function _send_contact_email($id, $name, $phone, $email, $message)
    {
        // Use Ion Auth config values if available
        $from_email = $this->config->item('admin_email', 'ion_auth') ?: 'info@nrsparking.com.au';
        $from_name  = $this->config->item('site_title', 'ion_auth') ?: 'NRS Parking';

        // Where admin should receive contact messages
        // You can also store this in config.php if you want
        $admin_to = 'info@nrsparking.com.au';

        $data = [
            'id'      => $id,
            'name'    => $name,
            'phone'   => $phone,
            'email'   => $email,
            'message' => $message,
            'date'    => date('d M Y, h:i A'),
        ];

        // Admin email template (in website module views)
        $admin_html = $this->load->view('website/emails/contact_admin', $data, TRUE);

        $this->email->clear(TRUE);
        $this->email->from($from_email, $from_name);
        $this->email->to($admin_to);
        $this->email->reply_to($email, $name);
        $this->email->subject('New Contact Message - NRS Parking (#' . $id . ')');
        $this->email->message($admin_html);

        $ok_admin = $this->email->send();
        if (!$ok_admin) {
            // log_message('error', $this->email->print_debugger(['headers']));
            return FALSE;
        }

        // OPTIONAL: customer confirmation email
        $user_html = $this->load->view('website/emails/contact_user', $data, TRUE);

        $this->email->clear(TRUE);
        $this->email->from($from_email, $from_name);
        $this->email->to($email);
        $this->email->subject('We received your message - NRS Parking');
        $this->email->message($user_html);
        $this->email->send(); // don't fail whole request if this fails

        return TRUE;
    }
}
