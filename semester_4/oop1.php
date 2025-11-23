<?php
class fruit {
    public $name;
    public $color;

    // function set_name($name){
    //     $this->name = $name;
    // }
    // function get_name(){
    //     return $this->name;
    // }

    // function set_color($color){
    //     $this->color = $color;
    // }
    // function get_color(){
    //     return $this->color;
    // }
    function __construct($name, $color){
        $this->name = $name;
        $this->color = $color;
    }
    private function get_name(){
        return $this->name;
    }
    function get_color(){
        return $this->color;
    }
    function description(){
        echo "Buah ".$this->get_name(). " bewarna ".$this->color;
    }
}
$apple = new fruit('Apple', 'Red');
$apple->description();

class strawberry extends fruit {
    public $taste

    function __construct($name, $color, $taste){
        $this->name;
        $this->color;
        $this->taste = $taste;
    }

    public function mesege(){
        echo "Saya buah strobery";
    }
}
// echo $apple->get_name();
// echo $apple->get_color();
// $banana = new fruit();
// $apple->set_name('Apple');
// $banana->set_name('Banana');

// echo $apple->get_name();
// echo"<br>";
// echo $banana->get_name();

//     function __construct($name, $color){
//         $this->name = $name;
//         $this->color = $color;
//     }
//     function get_name(){
//         return $this->name;
//     }
//     function get_color(){
//         return $this->color;
//     }
// }
// $apple = new fruit('Apple', 'Red');
// echo $apple->get_name();
?>