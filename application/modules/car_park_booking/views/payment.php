<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css" />    
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<style type="text/css">
    .panel-title {
    display: inline;
    font-weight: bold;
    }
    .display-table {
        display: table;
    }
    .display-tr {
        display: table-row;
    }
    .display-td {
        display: table-cell;
        vertical-align: middle;
        width: 61%;
    }
    .control-label{
    	color: #050505;
    }
    .form-control{
    	border-radius: 0px !important;
    }
    .panel-default {
	    margin-top: 40px;
	    margin-bottom: 40px;
	}
	.content-header h1 {
	    font-size: 2.2rem !important;
	}
	.card-title {
	    float: left;
	    font-size: 1.6rem !important;
	    font-weight: 400;
	    margin: 0;
	}
	.card {
	    box-shadow: none !important;
	}
</style>
<section class="content-header">
   <div class="container-fluid">
      <div class="row mb-2">
         <div class="col-sm-6"> <h1><?=$meta_title?></h1> </div>
         <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
               <li class="breadcrumb-item"><a href="<?=base_url()?>">Home</a></li>
               <li class="breadcrumb-item active"><?=$module_title?></li>
               <li class="breadcrumb-item active"><?=$meta_title?></li>
            </ol>
         </div>
      </div>
   </div><!-- /.container-fluid -->
</section>

<section class="content">
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-12">
            <div class="card card-success">
               <div class="card-header">
                  <h3 class="card-title"><?=$meta_title?> Information</h3> 
               </div>
               <div class="card-body">
                     <div class="row">
				        <div class="col-md-6 col-md-offset-3">
				            <div class="panel panel-default credit-card-box">
				                <div class="panel-heading display-table" >
				                    <div class="row display-tr" >
				                        <h3 class="panel-title display-td" >Payment Details</h3>
				                        <div class="display-td" >                            
				                            <img class="img-responsive pull-right" src="http://i76.imgup.net/accepted_c22e0.png">
				                        </div>
				                    </div>                    
				                </div>
				                <div class="panel-body">
				    
				                    <?php if($this->session->flashdata('success')){ ?>
				                    <div class="alert alert-success text-center">
				                            <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
				                            <p><?php echo $this->session->flashdata('success'); ?></p>
				                        </div>
				                    <?php } ?>

				                    <?php if($this->session->flashdata('warning')){ ?>
				                    <div class="alert alert-warning text-center">
				                            <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
				                            <p><?php echo $this->session->flashdata('warning'); ?></p>
				                        </div>
				                    <?php } ?>
				     
				                    <form role="form" action="<?=base_url()?>car_park_booking/paymentPost" method="post" class="require-validation"
				                                                     data-cc-on-file="false"
				                                                    data-stripe-publishable-key="<?php echo $this->config->item('stripe_key') ?>"
				                                                    id="payment-form">
				     
				                        <div class='row'>
				                            <div class='col-xs-12 form-group card required'>
				                                <label class='control-label'>Card Number</label>
				                                <input
				                                    autocomplete='off' class='form-control card-number' size='20'
				                                    type='text'>
				                            </div>
				                        </div>
				      
				                        <div class='row'>
				                            <div class='col-xs-12 col-md-4 form-group cvc required'>
				                                <label class='control-label'>CVC</label> <input autocomplete='off'
				                                    class='form-control card-cvc' placeholder='ex. 311' size='4'
				                                    type='text'>
				                            </div>
				                            <div class='col-xs-12 col-md-4 form-group expiration required'>
				                                <label class='control-label'>Expiration Month</label> <input
				                                    class='form-control card-expiry-month' placeholder='MM' size='2'
				                                    type='text'>
				                            </div>
				                            <div class='col-xs-12 col-md-4 form-group expiration required'>
				                                <label class='control-label'>Expiration Year</label> <input
				                                    class='form-control card-expiry-year' placeholder='YYYY' size='4'
				                                    type='text'>
				                            </div>
				                        </div>
				      
				                        <div class='row'>
				                            <div class='col-md-12 error form-group hide'>
				                                <div class='alert-danger alert'>Please correct the errors and try
				                                    again.</div>
				                            </div>
				                        </div>
				      
				                        <div class="row">
				                            <div class="col-xs-12 text-center">
				                            	<input type='hidden' name="booking_id" value="<?=$info->id?>" class='form-control card-number'> 
				                                <input type='hidden' name="booking_amount" value="<?=$info->amount?>" class='form-control card-number'>
				                                <button class="btn btn-success btn-lg btn-block" type="submit" onclick="return confirm('Are you sure?');">Pay Now ($<?=$info->amount?>)</button>
				                            </div>
				                        </div>
				                             
				                    </form>
				                </div>
				            </div>        
				        </div>
				    </div>  
               </div>
            </div>
         </div>
      </div>
</div><!-- /.container-fluid -->
</section>


<script type="text/javascript" src="https://js.stripe.com/v2/"></script>
     
<script type="text/javascript">
$(function() {
    var $form         = $(".require-validation");
  $('form.require-validation').bind('submit', function(e) {
    var $form         = $(".require-validation"),
        inputSelector = ['input[type=email]', 'input[type=password]',
                         'input[type=text]', 'input[type=file]',
                         'textarea'].join(', '),
        $inputs       = $form.find('.required').find(inputSelector),
        $errorMessage = $form.find('div.error'),
        valid         = true;
        $errorMessage.addClass('hide');
 
        $('.has-error').removeClass('has-error');
    $inputs.each(function(i, el) {
      var $input = $(el);
      if ($input.val() === '') {
        $input.parent().addClass('has-error');
        $errorMessage.removeClass('hide');
        e.preventDefault();
      }
    });
     
    if (!$form.data('cc-on-file')) {
      e.preventDefault();
      Stripe.setPublishableKey($form.data('stripe-publishable-key'));
      Stripe.createToken({
        number: $('.card-number').val(),
        cvc: $('.card-cvc').val(),
        exp_month: $('.card-expiry-month').val(),
        exp_year: $('.card-expiry-year').val()
      }, stripeResponseHandler);
    }
    
  });
      
  function stripeResponseHandler(status, response) {
        if (response.error) {
            $('.error')
                .removeClass('hide')
                .find('.alert')
                .text(response.error.message);
        } else {
            var token = response['id'];
            $form.find('input[type=text]').empty();
            $form.append("<input type='hidden' name='stripeToken' value='" + token + "'/>");
            $form.get(0).submit();
        }
    }
     
});
</script>