<?php
// Single Inheritance
class Vehicle {
    public function displayType() {
        echo "This is a Vehicle.<br>";
    }
}

class Car extends Vehicle {
    public function brand() {
        echo "Brand: Toyota<br>";
    }
}

echo "Single Inheritance:<br>";
$obj = new Car();
$obj->displayType();
$obj->brand();

echo "<br>";

// Multilevel Inheritance
class Animal {
    public function eat() {
        echo "Animal eats.<br>";
    }
}

class Dog extends Animal {
    public function bark() {
        echo "Dog barks.<br>";
    }
}

class Puppy extends Dog {
    public function weep() {
        echo "Puppy weeps.<br>";
    }
}

echo "Multilevel Inheritance:<br>";
$puppy = new Puppy();
$puppy->eat();
$puppy->bark();
$puppy->weep();
?>
