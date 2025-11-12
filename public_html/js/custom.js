(function($){
$(document).ready(function(){

  $(".amount_to_be_paid").hide();

    $("input[name=registration_category], input[name=accomodation]").click(function(){
      $(".amount_to_be_paid").show();
      var registration_amount = parseInt($("input[name=registration_category]:checked").val()) || 0;
      var accomodation_amount = parseInt($("input[name=accomodation]:checked").val()) || 0;

      var total_amount = parseInt(registration_amount)+parseInt(accomodation_amount);

      $(".amount_to_be_paid span").text(total_amount);
      $("input[name=amount]").val(total_amount);

    });


  $(".presenting_paper input").change(function(){
    var paper_value = $(this).val();

    if(paper_value == "yes"){

      $(".title_of_the_paper").show();
      $(".paper_id").show();
      $(".presenting_author").show();
     }
    else{

      $(".title_of_the_paper").hide();
      $(".paper_id").hide();
      $(".presenting_author").hide();
    }

  });

  $(".accomodation_required input").change(function(){
    var paper_value = $(this).val();
    if(paper_value == "yes"){
      $(".accomodation").show();
    }
    else{
      $(".accomodation").hide();
    }

  });

  $(".submit_button input[type=submit]").click(function(){

      //validate name and other compulsory fields
      var name = $('input[name="username"]').val();
      var title_of_the_paper = $('input[name="title_of_the_paper"]').val();
      var paper_id = $('input[name="paper_id"]').val();
      var presenting_author = $('input[name="presenting_author"]').val();
      var designation = $('input[name="designation"]').val();
      var affiliation = $('input[name="affiliation"]').val();
      var qualification = $('input[name="qualification"]').val();
      var gender = $('input[name="gender"]').val();
      var address1 = $('input[name="address1"]').val();
      var city = $('input[name="city"]').val();

      var registration_category = $('input[name="registration_category"]').val();


      if ((name.length < 2) || (address1.length < 2)|| (city.length < 2) || (designation.length < 2)|| (affiliation.length < 2)|| (qualification.length < 2)|| (gender.length < 2)){
          alert('Please fill all the compulsory fields.');
          return false;
      }

      //validate email
      var email = $('input[name="email"]').val(),
          emailReg = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
      if(!emailReg.test(email) || email == ''){
           alert('Please enter a valid email address.');
           return false;
      }

      //validate phone
      var mobile = $('input[name="mobile"]').val(),
          intRegex = /[0-9 -()+]+$/;
      if((mobile.length < 6) || (!intRegex.test(mobile))){
           alert('Please enter a valid mobile number.');
           return false;
      }


  });

    



});

}(jQuery));