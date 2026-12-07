<?php
    class namedetail
    {
        private $name;
        private $address;
        public function datadis()
        {
            $name="Ram Kumar Shrestha";
            $address="from KTM";
            echo $name;
            echo $address;
        }
    }
    $object=new namedetail;//creating an object
    $object->datadis();//calling method datadis()


?>
