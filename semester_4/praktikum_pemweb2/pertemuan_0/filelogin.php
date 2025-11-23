<?php?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form login</title>
    <style>
        body{
            display: flex;
            justify-content: center;
        }
        #user, #sandi {
            border: none;
            margin-top: 10px;
            margin-left: -100px;
            
        }
        #forget{
            color: #5a5a5a;
        }
        #kolom1{
            text-align: center;
            background-color: rgb(255, 255, 255);
            width: 300px;
            height: 300px;
            margin: auto;
            margin-top: 10px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 5px 5px 10px;
            
        }
        #kolom2{
            background-color: blueviolet;
            background-image: linear-gradient(to bottom right, blueviolet, red);
            width: 430px;
            height: 430px;
            text-align: center;
            padding-top: 40px;
            border-radius: 10px;
        }
        a{
            text-decoration-line: none;
        }
        #tombol{
            padding-left: 30px;
            padding-right: 30px;
            padding-top: 8px;
            padding-bottom: 8px;
            border-radius: 8px;

        }
        
    </style>
</head>
<body>
    <div id="kolom2">
        <div id="kolom1">
            <h1 id="judul">Login</h1><hr>
            <input id="user" type="text" placeholder="Username"><br><hr>
            <input id="sandi" type="password" placeholder="Password"><hr>
            <a href="" id="forget">Forget Password?</a><br><br>
            <button id="tombol" type="button" onclick="myfu()"><b>Login</b></button>
            <p>Not a Member? <a href="">Sign Up</a></p>
        </div>
        
    </div>
</body>
<script>
    function myfu(){
        var user = document.getElementById("user").value;
        alert("Selamat Datang "+user);
        document.getElementById("judul").innerHTML = "selamat datang " + user;
    }

    </script>

</html>