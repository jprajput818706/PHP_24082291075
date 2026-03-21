<?php


echo "Write a PHP script to demonstrate inheritance and method overriding in PHP.<br>";
echo "Name : Jadav jay <br>";
echo "Enrollment Number : 24082291075 <br>";
echo "------------------------------------------<br>";

class Animal {
    public function speak() {
        echo "Animal makes a sound<br>";
    }
}


class Dog extends Animal {
    
    public function speak() {
        echo "Dog barks";
    }
}


$animal = new Animal();
$animal->speak(); 

$dog = new Dog();
$dog->speak();    

?>