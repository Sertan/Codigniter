<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Users extends CI_Controller
{
	public function __construct()
	{
		parent::__construct(); 
		$this->load->model('User_Model');
	}


	public function index()
	{

        $users = $this->User_Model->get_all("created_at DESC");
		$viewData = new stdClass();
		$viewData->kullanicilar=$users;
		$viewData->users=$users;
		$this->load->view("Users_v",$viewData);


	}

	public function save()
	{
		/* kütüphane yükleme işlemi */
		$this->load->library('form_validation');

		/* Kurallar Yazılır */

		$this->form_validation->set_rules("ad","Kullanıcının İsmi","required|trim");
		$this->form_validation->set_rules("soyad","Kullanıcının Soyismi","required|trim");
		$this->form_validation->set_rules("mail","Kullanıcının Email","required|trim|valid_email|is_unique[users.email]");
		$this->form_validation->set_rules("sifre","Parola","required|trim");
		$this->form_validation->set_rules("sifreTekrar","Parola Tekrarı","required|trim|matches[password]");
	    
		/* Hata Mesajları */

		$this->form_validation->set_message(
			array(
				"required"		=> "<b>{field}</b> alanı doldurulmalıdır.",
				"valid_email"	=> "<b>{field}</b> alanı alanı geçerli bir email adresi değildir.",
				"is_unique"		=> "<b>{field}</b> alanı alanı daha önceden veri tabanında kayıtlıdır.",
				"matches"		=> "<b>{field}</b> şifreler birbiriyle eşleşmiyor."

			)
		);

			/* Validasyon işlemi kurallara göre çalıştırılır */
			$validation = $this->form_validation->run();

			if ($validation)
	{
				$data = array(
			 		'name'=> $this->input->post('ad'),
			 		'surname'=> $this->input->post('soyad'),
			 		'email'=> $this->input->post('mail'),
			 		'password'=> md5($this->input->post('sifre'))	
				);
			 $insert = $this->User_Model->add($data);
			
			if($insert)
		{
			 echo "Kayıt Başarılı";
		}else
			{
				echo "Kayıt Başarısız";
			}
	}else {
			
				$viewData= new stdClass();
				$viewData->formError=true;
				$this->load->view("Users_v", $viewData);
	    }
}

			

   public function getAll(){
    $users=$this->User_Model->get_all("created_at DESC");
    echo "<pre>";
    print_r($users);
    echo "</pre>";
}


  public function _get(){
    $users=$this->User_Model->get(
        array(
            "id" => 3
        )
    );
    echo "<pre>";
    print_r($users);
    echo "</pre>";

  }
	
	
	
	}


