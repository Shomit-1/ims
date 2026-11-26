
   //Toottip
	var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
	var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
	  return new bootstrap.Tooltip(tooltipTriggerEl)
	})
   $(document).ready(function(){
        $('.hideall').hide(); 
        $('.paymentDv input[type="radio"]').click(function() {
          if($(this).attr('id') == 'bank') {
               $('.bankDv').show();       
          }
          else {
               $('.bankDv').hide();   
          }
      });
        $('.paymentDv input[type="radio"]').click(function() {
          if($(this).attr('id') == 'upi') {
               $('.upiDv').show();       
          }
          else {
               $('.upiDv').hide();   
          }
      });
       $(".edit_student").click(function(){
       $(".edit_box").slideDown();
   });
   $(".coupon_question").click(function() {
    if($(this).is(":checked")) {
        $(".answer").show(300);
    } else {
        $(".answer").hide(200);
    }
});
   $(".coupon_question1").click(function() {
    if($(this).is(":checked")) {
        $(".answer1").show(300);
    } else {
        $(".answer1").hide(200);
    }
});
   	$('.paymentDv input[type="radio"]').click(function() {
          if($(this).attr('id') == 'cheque') {
               $('.chequeDv').slideDown('slow');    
          }
          else {
               $('.chequeDv').slideUp('slow');   
          }
      });
      $('#cus_type').change(function(){
        $(".showName").hide();
        $('.' + $(this).val()).show();
    });
   	$('.refund input[type="radio"]').click(function() {
          if($(this).attr('id') == 'refundy') {
               $('.refund_dv').slideDown('slow');    
          }
          else {
               $('.refund_dv').slideUp('slow');   
          }
      });
      $(".srch_spn").click(function(){
			$(".right_panel").addClass("right_0");
		});
      $(".close_right_panel").click(function(){
			$(".right_panel").removeClass("right_0");
		});
      //filter check
		$('.filter_check').change(function(event){
         if(this.checked)
             $(this).parent().find(".fliter_search").fadeIn();
         else
              $(this).parent().find(".fliter_search").hide();

     });
        //ac/nonac rate
        $(".ac").click(function(){
           $(".nonac").removeClass('btn-primary');
           $(".ac").addClass('btn-primary');
           $(".ac_rate").show();
           $(".nonac_rate").hide();
        });
        $(".nonac").click(function(){
           $(".ac").removeClass('btn-primary');
           $(".nonac").addClass('btn-primary');
           $(".nonac_rate").show();
           $(".ac_rate").hide();
        });
        $(".addBtn").click(function(){
			$(".listHide").slideUp();
			$(".addSlide").slideDown();
           $(".allCateLi").removeClass("active");
		});
        $(".shwAlert").click(function(){
			$(".addSlide").slideDown();
         setTimeout(function(){ $(".alert_span").fadeIn(); }, 500);
			setTimeout(function(){ $(".alert_span").fadeOut(); }, 3000);
		});
        $(".starter_veg").click(function(){
           $(".allCateLi").removeClass("active");
           $(this).addClass("active");
			$(".allCate").hide();
			$(".starter_veg_li").show();
			$(".addBtnShw").show();
		});
        $(".starter_nonVeg").click(function(){
           $(".allCateLi").removeClass("active");
           $(this).addClass("active");
			$(".allCate").hide();
			$(".starter_nonveg_li").show();
			$(".addBtnShw").show();
		});
        $(".starter_all").click(function(){
           $(".allCateLi").removeClass("active");
           $(this).addClass("active");
			$(".allCate").hide();
			$(".starter_veg_li").show();
			$(".starter_nonveg_li").show();
			$(".addBtnShw").show();
		});
        $(".maincourse_veg").click(function(){
           $(".allCateLi").removeClass("active");
           $(this).addClass("active");
			$(".allCate").hide();
			$(".maincourse_veg_li").show();
			$(".addBtnShw").show();
		});
        $(".maincourse_nonVeg").click(function(){
           $(".allCateLi").removeClass("active");
           $(this).addClass("active");
			$(".allCate").hide();
			$(".maincourse_nonveg_li").show();
			$(".addBtnShw").show();
		});
        $(".maincourse_all").click(function(){
           $(".allCateLi").removeClass("active");
           $(this).addClass("active");
			$(".allCate").hide();
			$(".maincourse_veg_li").show();
			$(".maincourse_nonveg_li").show();
			$(".addBtnShw").show();
		});
      $(".na").click(function(){
           $(".allCateLi").removeClass("active");
           $(this).addClass("active");
			$(".allCate").slideUp();
			$(".naDv").slideDown();
			$(".addBtnShw").show();
		});
      $(".addBtn1").click(function(){
         $(".addSlide1").slideDown();
         });
      $(".addBtn2").click(function(){
         $(".srchHide").slideUp();
         $(".addSlide2").slideDown();
         });
      $(".addBtn3").click(function(){
         $(".addSlide3").slideDown();
         });
         $('.paymentDv input[type="radio"]').click(function() {
          if($(this).attr('id') == 'Wallet') {
               $('.walletDv').show();       
          }
          else {
               $('.walletDv').hide();   
          }
      });
      $(".addLabel").click(function() {
        $(this).css("visibility", "hidden");
        setTimeout(function() {
           $(".success_fxd").show();
        }, 200);
        setTimeout(function() {
           $(".hideAfterAdd").hide();
        }, 200);
        setTimeout(function() {
           $(".labelList").slideDown();
        }, 300);
        setTimeout(function() {
           $(".success_fxd").hide();
        }, 3000);
     });
      $(".rejectLabel").click(function() {
        $(this).css("visibility", "hidden");
        setTimeout(function() {
           $(".reject_fxd").show();
        }, 200);
        setTimeout(function() {
           $(".hideAfterreject").hide();
        }, 200);
        setTimeout(function() {
           $(".reject_fxd").hide();
        }, 3000);
     });
      $('.toggle-sidebar').click(function(event){
			event.stopPropagation();
            $("header").toggleClass("leftOut");
            $(".page-body").toggleClass("m-l-0");
            $("footer").toggleClass("m-l-0");
            $(".mega_menu").hide();
            $(".overlay").hide();
         });
         $("body").click(function () {
             $(".mega_menu").hide();
             $(".overlay").hide();
         });
        $(".dropdwn").click(function (event){
			event.stopPropagation();
         $(".mega_menu").hide();
            $(this).find(".mega_menu").show();
            $(".overlay").show();
        });
        $(".shrt_menu_li").click(function (event){
			event.stopPropagation();
            $(this).find(".shrt_menu").toggle();
        });
        $(".labelLi").click(function () {
            $(".allUser").hide();
            $(".labelCreatorDv").slideDown();
        });
        $(".productionLi").click(function () {
            $(".allUser").hide();
            $(".productionUserDv").slideDown();
        });
        $(".stockLi").click(function () {
            $(".allUser").hide();
            $(".stockUserDv").slideDown();
        });
     });
     $(function() {
         $('#foodItem').change(function(){
            if($('#foodItem').val() == 'vegThali') {
                  $('.vegThaliDv').slideDown(); 
            } else {
                  $('.vegThaliDv').slideUp(); 
            } 
         });
         $('#foodItem').change(function(){
            if($('#foodItem').val() == 'coffee') {
                  $('.coffeeDv').slideDown(); 
            } else {
                  $('.coffeeDv').slideUp(); 
            } 
         });
         $('#foodItem').change(function(){
            if($('#foodItem').val() == 'burger') {
                  $('.burgerDv').slideDown(); 
            } else {
                  $('.burgerDv').slideUp(); 
            } 
         });
      });
      
      $(function() {
  $('#foodCategory').change(function(){
    $(".changetocol-md-3").removeClass('col-md-5');
    $(".changetocol-md-3").addClass('col-md-3');
    $('.cateType').hide();
    $('.' + $(this).val()).show();
  });
});