<!-- <html>
<body>
	<h1><?php echo sprintf(lang('email_activate_heading'), $identity);?></h1>
	<p><?php echo sprintf(lang('email_activate_subheading'), anchor('auth/activate/'. $id .'/'. $activation, lang('email_activate_link')));?></p>
</body>
</html> -->
<html>
<head>
	<style type="text/css">
		p{font-size: 16px;margin: 0px; padding: 2px;}
	</style>
</head>
<body>
	<p>Hi New User,</p>
	<br>
	<br>
	<p>Thank you for signing up with NRS Parking.</p>
	<br>
	<p>This is the final step before you can click and park with ease! Please click the following link to activate your account.</p>
	<br>
	<br>
	<p><?php echo sprintf(lang('email_activate_subheading'), anchor('auth/activate/'. $id .'/'. $activation, lang('email_activate_link')));?></p>
	<br>
	<br>
	<p>Kind Regards,</p>
	<p>The NRS Parking Team</p>
	<img style="width: 80px;" src="<?=base_url()?>awedget/img/logo-final.png" alt="Logo">

</body>
</html>