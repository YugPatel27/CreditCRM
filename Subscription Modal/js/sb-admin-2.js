(function($) {
  "use strict"; // Start of use strict

  $(document).ready(function() {
    "use strict"; // Ensure strict mode is enabled

    // Toggle the side navigation
    $("#sidebarToggle, #sidebarToggleTop").on('click', function(e) {
      $("body").toggleClass("sidebar-toggled");
      $(".sidebar").toggleClass("toggled");
      if ($(".sidebar").hasClass("toggled")) {
        $('.sidebar .collapse').collapse('hide');
      }
    });

    // Close any open menu accordions when window is resized below 768px
    $(window).resize(function() {
      if ($(window).width() < 768) {
        $('.sidebar .collapse').collapse('hide');
      }

      // Toggle the side navigation when window is resized below 480px
      if ($(window).width() < 480 && !$(".sidebar").hasClass("toggled")) {
        $("body").addClass("sidebar-toggled");
        $(".sidebar").addClass("toggled");
        $('.sidebar .collapse').collapse('hide');
      }
    });

    // Prevent the content wrapper from scrolling when the fixed side navigation is hovered over
    $('body.fixed-nav .sidebar').on('mousewheel DOMMouseScroll wheel', function(e) {
      if ($(window).width() > 768) {
        var e0 = e.originalEvent,
          delta = e0.wheelDelta || -e0.detail;
        this.scrollTop += (delta < 0 ? 1 : -1) * 30;
        e.preventDefault();
      }
    });

    // Scroll to top button appear
    $(document).on('scroll', function() {
      var scrollDistance = $(this).scrollTop();
      if (scrollDistance > 100) {
        $('.scroll-to-top').fadeIn();
      } else {
        $('.scroll-to-top').fadeOut();
      }
    });

    // Smooth scrolling using jQuery easing
    $(document).on('click', 'a.scroll-to-top', function(e) {
      var $anchor = $(this);
      $('html, body').stop().animate({
        scrollTop: ($($anchor.attr('href')).offset().top)
      }, 1000, 'easeInOutExpo');
      e.preventDefault();
    });

    // Custom validation script For Login Modal
    $('#loginForm').submit(function(e) {
      e.preventDefault();
      var email = $('#exampleInputEmail').val().trim();
      var password = $('#exampleInputPassword').val().trim();

      // Regular expression for email validation
      var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      // Check if email is empty or not in proper format
      if (!email || !emailRegex.test(email)) {
        $('#emailError').text('Please enter a valid email address.');
        return;
      }

      // Check if password is empty
      if (!password) {
        $('#passwordError').text('Please enter your password.');
        return;
      }

      console.log('Email:', email);
      console.log('Password:', password);

      this.submit();
    });

    // Custom validation script for Register Modal
    $('#registerForm').submit(function(e) {
      e.preventDefault();
      var email = $('#exampleInputEmail').val().trim();
      var password = $('#exampleInputPassword').val().trim();
      var repeatPassword = $('#exampleRepeatPassword').val().trim();

      // Regular expression for email validation
      var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      // Check if email is empty or not in proper format
      if (!email || !emailRegex.test(email)) {
        $('#emailError').text('Please enter a valid email address.');
        return;
      }

      // Check if password is empty or not meeting requirements
      var passwordRegex = /^(?=.*[a-zA-Z])(?=.*\d)(?=.*[!@#$%^&*]).{8,}$/;
      if (!password || !passwordRegex.test(password)) {
        $('#passwordError').text('Password must be at least 8 characters long and include a mix of letters, numbers, and symbols.');
        return;
      }

      // Check if passwords match
      if (password !== repeatPassword) {
        $('#passwordError').text('Passwords do not match.');
        return;
      }

      console.log('Email:', email);
      console.log('Password:', password);
      console.log('Repeat Password:', repeatPassword);

      // If all validations pass, submit the form
      this.submit();
    });

    var logoutButton = document.getElementById("logoutButton");
    if (logoutButton) {
      logoutButton.addEventListener("click", function() {
        window.location.href = "../Main Website/index.php";
      });
    }

    function saveProfile() {
      var username = document.getElementById('username').value.trim();
      var email = document.getElementById('email').value.trim();
      var phone = document.getElementById('phone').value.trim();

      // Update the profile details
      document.querySelector('#profileModal p:nth-child(2)').innerHTML = "<strong>Email:</strong> " + email;
      document.querySelector('#profileModal p:nth-child(3)').innerHTML = "<strong>Phone:</strong> " + phone;

      // Close the modal
      $('#profileModal').modal('hide');
    }

    function togglePasswordVisibility() {
      var passwordField = document.getElementById("password");
      var eyeIcon = document.getElementById("toggleEye");
      if (passwordField.type === "password") {
        passwordField.type = "text";
        eyeIcon.className = "glyphicon glyphicon-eye-close";
      } else {
        passwordField.type = "password";
        eyeIcon.className = "glyphicon glyphicon-eye-open";
      }
    }
  });

  // Define a function to handle dropdown menu optimization
  function optimizeDropdownMenu(menuId, loadDataFunction) {
    var dropdownMenu = document.getElementById(menuId);
    var dataLoaded = false;

    function loadData() {
      if (dataLoaded) return;
      loadDataFunction();
      dataLoaded = true;
      dropdownMenu.removeEventListener('click', loadData);
    }

    dropdownMenu.addEventListener('click', loadData);
  }

  optimizeDropdownMenu('navbarDropdowncomp', function() {
    console.log('Data loaded for Companies dropdown menu');
  });

  optimizeDropdownMenu('navbarDropdownpolicycat', function() {
    console.log('Data loaded for Policy Categories dropdown menu');
  });
})(jQuery);
