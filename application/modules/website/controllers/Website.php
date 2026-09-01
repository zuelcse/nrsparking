<?php defined('BASEPATH') or exit('No direct script access allowed');



class Website extends CI_Controller {

	public $data = [];



	public function __construct() {

		parent::__construct();
        $this->load->model('Website_model');

	}



	public function index() {

		// Load View

      	// $this->data['meta_title'] = 'My Profile';

		$data['domain_title'] = "Monthly paid parking space nearst Leonards train Station";

		$this->load->view('index.php',$data);

	}



	// public function casual_parking() {

		// Load View

      	// $this->data['meta_title'] = 'My Profile';

		// $data['domain_title'] = $this->lang->line('domain_title');

		// $this->load->view('casual_parking.php',$data);

	// }



	public function about_us(){   

        $this->data['meta_title'] = 'About us';        

        $this->data['subview'] = 'about_us';
        
        $data['domain_title'] = "NRS Parking Car Parking Spaces for Rent in Sydney";

        $this->load->view('about_us.php',$data);

    }

    public function blogs(){   

        $this->data['meta_title'] = 'Blog';        

        $this->data['subview'] = 'blogs';
        $this->data['blogs'] = $this->Website_model->getWhere('blogs', $id, 'id');
        // echo count($this->data['blogs']);
        // exit;
        $this->data['domain_title'] = "NRS Parking Car Parking Spaces for Rent in Sydney";

        $this->load->view('blogs.php',$this->data);

    }

    public function blog_details($slug){
        $this->data['meta_title'] = 'Blog Details';        

        $this->data['subview'] = 'blog_details';
        $this->data['blogs'] = $this->Website_model->getWhere('blogs', $slug, 'slug');
        // print_r($this->data['blogs'][0]['id'].'D');
        // exit;
        $this->data['domain_title'] = "NRS Parking Car Parking Spaces for Rent in Sydney";
        $this->data['recent_posts'] = $this->Website_model->getRecentPublished(6, $this->data['blogs'][0]['id']);

        $this->load->view('blog_details.php',$this->data);
    }

    

    public function pricing(){   

        $this->data['meta_title'] = 'Pricing';        

        $this->data['subview'] = 'pricing';
        
        $data['domain_title'] = "Have a look at the pricing plan | NRS Parking";

        $this->load->view('pricing.php',$data);

    }



    public function contact_us(){   

        $this->data['meta_title'] = 'Contact us';        

        $this->data['subview'] = 'contact_us';
        $data['domain_title'] = "For secured parking space contact us now | NRS Parking";
        
        $this->load->view('contact_us.php',$data);

    }



    public function booking_on_the_run(){   

        $this->data['meta_title'] = 'Booking on the run';        

        $this->data['subview'] = 'booking_on_the_run';
        
        $data['domain_title'] = "Book your parking space now at NRS Parking";

        $this->load->view('booking_on_the_run.php',$data);

    }

    public function casual_parking(){   

        $this->data['meta_title'] = 'Casual Parking';        

        $this->data['subview'] = 'casual_parking';

        $this->load->view('casual_parking.php',$data);

    }

    public function early_bird_parking(){   

        $this->data['meta_title'] = 'Early Bird Parking';        

        $this->data['subview'] = 'early_bird_parking';

        $this->load->view('early_bird_parking.php',$data);

    }

    public function monthly_parking(){   

        $this->data['meta_title'] = 'Monthly Parking';        

        $this->data['subview'] = 'monthly_parking';

        $this->load->view('monthly_parking.php',$data);

    } 
    
    public function dev(){
        // Never discard the function, 09/04/2020
        echo 'Zuel Ali <br>zuel.cse@gmail.com <br>+8801738051123';
    }



}

