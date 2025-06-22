<?php

namespace App\Controller;

use App\Controller\AppController;

class IndexController extends AppController
{
    public function home()
    {
        $this->set("title", "Welcome to the Image Manager");
    }
    
    public function aboutUs()
    {
        $this->set("title", "About Us");
        $this->set("content", "We are a team dedicated to providing the best image management solutions.");
    }
}
