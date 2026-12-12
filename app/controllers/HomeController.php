<?php

/* class HomeController
{
    public function index($id, $id2)
    {


        echo $id2;
        echo 'Hello form homeController!';

    }
} */
class HomeController
{
    public function index()
    {

        View::load('home');

    }
}