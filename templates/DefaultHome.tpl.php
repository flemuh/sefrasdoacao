<?php
	$this->assign('title','SEFRASDOACAO | Home');
	$this->assign('nav','home');

	$this->display('_Header.tpl.php');
?>

	<div class="modal hide fade" id="getStartedDialog">
		<div class="modal-header">
			<a class="close" data-dismiss="modal">&times;</a>
			<h3>Sefras Doações</h3>
		</div>
		<div class="modal-body" style="max-height: 300px">
			<p>Regras a sere.</p>

			

		</div>
		<div class="modal-footer">
			<button id="okButton" data-dismiss="modal" class="btn btn-primary">Sair...</button>
		</div>
	</div>

	<div class="container">

		<!-- Main hero unit for a primary marketing message or call to action -->
		<div class="hero-unit">
		<center>
		<img src="images/Doacao.jpg" width="65%" height="30%"><br><br>
			<p><a class="btn"  href="">Agenda dos Proximos dias &raquo;</a></p>

			</center>
		
			<h1>Sefras Doações <i class="icon-thumbs-up"></i></h1>
			<p>Este Aplicativo foi destinado ao (Sefras).
			<h2>Uma entidade de cariedade que ajuda pessoas carentes.</p></h2>
			
			<p> Para saber mais entre no site do
			<a href="http://www.sefras.org.br/portal/">Sefras</a>.</p>
			
			
	<!-- 		<a class="btn btn-primary btn-large" data-toggle="modal" href="#getStartedDialog">Clique aqui &raquo;</a></p>-->
		</div>

		<!-- Example row of columns
		<div class="row">
			<div class="span3">
				<h1><p>Componentes Usado </h1>
				<h2><i class="icon-cogs"></i> Phreeze</h2>
				 <p>Phreeze is a MVC+ORM framework for PHP that provides
				 URL routing, object-oriented DB access and
				 RESTful JSON services which are consumed by the view layer.</p>
				<p><a class="btn" href="http://phreeze.com/">About Phreeze &raquo;</a></p>
			</div>
			
		</div>  -->

	</div> <!-- /container -->

<?php
	$this->display('_Footer.tpl.php');
?>