<?php
	$this->assign('title','SEFRASDOACAO Secure Example');
	$this->assign('nav','secureexample');
 if ($this->page != 'login') {

	/*?>	n é login<?php*/
 }
 if ($this->page == 'login') {
	/*?> é login<?php*/
		$this->display('_Header.tpl.php');
 }
?>

						
<div class="container">

	<?php if ($this->feedback) { ?>
		<div class="alert alert-error">
			<button type="button" class="close" data-dismiss="alert">×</button>
			<?php $this->eprint($this->feedback); ?>
		</div>
	<?php } ?>
	
	<!-- #### this view/tempalate is used for multiple pages.  the controller sets the 'page' variable to display differnet content ####  -->
	
	<?php if ($this->page == 'login') { ?>
	
		<!--<div class="hero-unit">
			
	
				<a href="secureadmin" class="btn btn-primary btn-large">Admin Page</a>
				<?php if (isset($this->currentUser)) { ?>
					<a href="logout" class="btn btn-primary btn-large">Logout</a>
				<?php } ?>
			</p>
		</div>
	-->
		<form class="well" method="post" action="login">
			<fieldset>
			<legend>Enter your credentials</legend>
				<div class="control-group">
				<input id="username" name="username" type="text" placeholder="Username..." />
				</div>
				<div class="control-group">
				<input id="password" name="password" type="password" placeholder="Password..." />
				</div>
				<div class="control-group">
				<button type="submit" class="btn btn-primary">Entrar</button>
				</div>
			</fieldset>
		</form>
	
	<?php } else {
	$this->display('_Header.tpl2.php');
	?>
	
	
		
		<div class="hero-unit">
		<h1>Area <?php $this->eprint($this->page == 'userpage' ? 'Administrativa' : 'Admin'); ?> </h1>	<!--	
			<p>This page is accessible only to <?php $this->eprint($this->page == 'userpage' ? 'authenticated users' : 'administrators'); ?>.  
			You are currently logged in as '<strong><?php $this->eprint($this->currentUser->Username); ?></strong>'</p>
			<p>

			<a href="logout" class="btn btn-primary btn-large">Logout</a> -->
		
			</p>
		</div>
	<?php } ?>

</div> <!-- /container -->

<?php
	$this->display('_Footer.tpl.php');
?>