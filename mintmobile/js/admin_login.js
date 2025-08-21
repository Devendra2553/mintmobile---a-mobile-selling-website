$(document).ready(function (){
    $("#admin-form").submit(function () {
        
        var username = $("#username").val();
        var password = $("#password").val();

        if (username != "admin" || password != "123") {

            $("#label-login").css("background-color","maroon");
            $("#label-login").text("Check Again");

            $("#label-username").css("color", "maroon");
            $("#username").css("border-color", "maroon");

            $("#label-password").css("color", "maroon");
            $("#password").css("border-color", "maroon");

            $("#btn-login").css("background-color", "maroon");

            return false;
        }

        else{

            $("#label-login").css("background-color","green");
            $("#label-login").text("Welcome Admin");

            $("#label-username").css("color", "green");
            $("#username").css("border-color", "green");

            $("#label-password").css("color", "green");
            $("#password").css("border-color", "green");

            $("#btn-login").css("background-color", "green");

        }

    });
});