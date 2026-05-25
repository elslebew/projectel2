<?php

$db = mysqli_connect("localhost", "root", "", "crud-el");

if (!$db) {
    die("Koneksi gagal: " . mysqli_connect_error());
}