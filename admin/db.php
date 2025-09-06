<?php
$conn = new mysqli("localhost", "root", "", "airwell");

                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }
?>