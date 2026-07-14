<?php
require 'index.php';
$CI =& get_instance();
$CI->load->model('Pesanan_model');
$orders = $CI->Pesanan_model->get_all_orders();
file_put_contents('test_dump.txt', print_r($orders, true));
