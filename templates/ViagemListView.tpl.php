<?php
	$this->assign('title','SEFRASDOACAO | Viagems');
	$this->assign('nav','viagems');

	$this->display('_Header.tpl2.php');
?>

<script type="text/javascript">
	$LAB.script("scripts/app/viagems.js").wait(function(){
		$(document).ready(function(){
			page.init();
		});
		
		// hack for IE9 which may respond inconsistently with document.ready
		setTimeout(function(){
			if (!page.isInitialized) page.init();
		},1000);
	});
</script>

<div class="container">

<h1>
	<i class="icon-th-list"></i> Viagens
	<span id=loader class="loader progress progress-striped active"><span class="bar"></span></span>
	<span class='input-append pull-right searchContainer'>
		<input id='filter' type="text" placeholder="Procurar..." />
		<button class='btn add-on'><i class="icon-search"></i></button>
	</span>
</h1>

	<!-- underscore template for the collection -->
	<script type="text/template" id="viagemCollectionTemplate">
		<table class="collection table table-bordered table-hover">
		<thead>
			<tr>
			<!--	<th id="header_Idviagem">Idviagem<% if (page.orderBy == 'Idviagem') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th> -->
				<th id="header_Idmotorista">Idmotorista<% if (page.orderBy == 'Idmotorista') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Idveiculo">Id Veiculo<% if (page.orderBy == 'Idveiculo') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Dataviagem">Data Viagem<% if (page.orderBy == 'Dataviagem') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Horasaida">Hora saída<% if (page.orderBy == 'Horasaida') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>

				<th id="header_Horachegada">Hora Chegada<% if (page.orderBy == 'Horachegada') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Kminicial">Km Inicial<% if (page.orderBy == 'Kminicial') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Kmfinal">Km Final<% if (page.orderBy == 'Kmfinal') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>

			</tr>
		</thead>
		<tbody>
		<% items.each(function(item) { %>
			<!--<tr id="<%= _.escape(item.get('idviagem')) %>">
			<!--	<td><%= _.escape(item.get('idviagem') || '') %></td> -->
				<td><%= _.escape(item.get('idmotorista') || '') %></td>
				<td><%= _.escape(item.get('idveiculo') || '') %></td>
				<td><%if (item.get('dataviagem')) { %><%= _date(app.parseDate(item.get('dataviagem'))).format('MMM D, YYYY') %><% } else { %>NULL<% } %></td>
				<td><%if (item.get('horasaida')) { %><%= _date(app.parseDate(item.get('horasaida'))).format('h:mm A') %><% } else { %>NULL<% } %></td>

				<td><%if (item.get('horachegada')) { %><%= _date(app.parseDate(item.get('horachegada'))).format('h:mm A') %><% } else { %>NULL<% } %></td>
				<td><%= _.escape(item.get('kminicial') || '') %></td>
				<td><%= _.escape(item.get('kmfinal') || '') %></td>

			</tr>
		<% }); %>
		</tbody>
		</table>

		<%=  view.getPaginationHtml(page) %>
	</script>

	<!-- underscore template for the model -->
	<script type="text/template" id="viagemModelTemplate">
		<form class="form-horizontal" onsubmit="return false;">
			<fieldset>
				<div id="idviagemInputContainer" class="control-group">
					<label class="control-label" for="idviagem">Id Viagem</label>
					<div class="controls inline-inputs">
						<span class="input-xlarge uneditable-input" id="idviagem"><%= _.escape(item.get('idviagem') || '') %></span>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="idmotoristaInputContainer" class="control-group">
					<label class="control-label" for="idmotorista">Id Motorista</label>
					<div class="controls inline-inputs">
						<select id="idmotorista" name="idmotorista"></select>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="idveiculoInputContainer" class="control-group">
					<label class="control-label" for="idveiculo">Id Veiculo</label>
					<div class="controls inline-inputs">
						<select id="idveiculo" name="idveiculo"></select>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="dataviagemInputContainer" class="control-group">
					<label class="control-label" for="dataviagem">Data Viagem</label>
					<div class="controls inline-inputs">
						<div class="input-append date date-picker" data-date-format="yyyy-mm-dd">
							<input id="dataviagem" type="text" value="<%= _date(app.parseDate(item.get('dataviagem'))).format('YYYY-MM-DD') %>" />
							<span class="add-on"><i class="icon-calendar"></i></span>
						</div>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="horasaidaInputContainer" class="control-group">
					<label class="control-label" for="horasaida">Hora Saída</label>
					<div class="controls inline-inputs">
						<div class="input-append bootstrap-timepicker-component">
							<input id="horasaida" type="text" class="timepicker-default input-small" value="<%= _date(app.parseDate(item.get('horasaida'))).format('h:mm A') %>" />
							<span class="add-on"><i class="icon-time"></i></span>
						</div>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="horachegadaInputContainer" class="control-group">
					<label class="control-label" for="horachegada">Hora Chegada</label>
					<div class="controls inline-inputs">
						<div class="input-append bootstrap-timepicker-component">
							<input id="horachegada" type="text" class="timepicker-default input-small" value="<%= _date(app.parseDate(item.get('horachegada'))).format('h:mm A') %>" />
							<span class="add-on"><i class="icon-time"></i></span>
						</div>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="kminicialInputContainer" class="control-group">
					<label class="control-label" for="kminicial">Km Inicial</label>
					<div class="controls inline-inputs">
						<input type="text" class="input-xlarge" id="kminicial" placeholder="Kminicial" value="<%= _.escape(item.get('kminicial') || '') %>">
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="kmfinalInputContainer" class="control-group">
					<label class="control-label" for="kmfinal">Km Final</label>
					<div class="controls inline-inputs">
						<input type="text" class="input-xlarge" id="kmfinal" placeholder="Kmfinal" value="<%= _.escape(item.get('kmfinal') || '') %>">
						<span class="help-inline"></span>
					</div>
				</div>
			</fieldset>
		</form>

		<!-- delete button is is a separate form to prevent enter key from triggering a delete -->
		<form id="deleteViagemButtonContainer" class="form-horizontal" onsubmit="return false;">
			<fieldset>
				<div class="control-group">
					<label class="control-label"></label>
					<div class="controls">
						<button id="deleteViagemButton" class="btn btn-mini btn-danger"><i class="icon-trash icon-white"></i> Delete Viagem</button>
						<span id="confirmDeleteViagemContainer" class="hide">
							<button id="cancelDeleteViagemButton" class="btn btn-mini">Cancel</button>
							<button id="confirmDeleteViagemButton" class="btn btn-mini btn-danger">Confirm</button>
						</span>
					</div>
				</div>
			</fieldset>
		</form>
	</script>

	<!-- modal edit dialog -->
	<div class="modal hide fade" id="viagemDetailDialog">
		<div class="modal-header">
			<a class="close" data-dismiss="modal">&times;</a>
			<h3>
				<i class="icon-edit"></i>Viagem
				<span id="modelLoader" class="loader progress progress-striped active"><span class="bar"></span></span>
			</h3>
		</div>
		<div class="modal-body">
			<div id="modelAlert"></div>
			<div id="viagemModelContainer"></div>
		</div>
		<div class="modal-footer">
			<button class="btn" data-dismiss="modal" >Cancelar</button>
			<button id="saveViagemButton" class="btn btn-primary">Salvar</button>
		</div>
	</div>

	<div id="collectionAlert"></div>
	
	<div id="viagemCollectionContainer" class="collectionContainer">
	</div>

	<p id="newButtonContainer" class="buttonContainer">
		<button id="newViagemButton" class="btn btn-primary">Adicionar Viagem</button>
	</p>
		<p id="newButtonContainer" class="buttonContainer">
		<button id="RelatorioViagemButton" class="btn btn-primary">Relatório Viagem</button>
	</p>
	
	

</div> <!-- /container -->
	<?php
	
	
	
	

if(isset($_POST["botao"])){
   

/*
-- Tabela exemplo
CREATE TABLE IF NOT EXISTS `pessoas` (
  `nome` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `pessoas`
--

INSERT INTO `pessoas` (`nome`) VALUES
('Thiago'),
('Edna');
*/

# Aqui incluímos a classe html2pdf.
include('html2pdf/html2pdf.class.php');

# Conexão mysql
$host    = 'localhost';
$usuario = 'root';
$senha   = '';
$bancoDados = 'sefrasdoacao';
$conect = mysql_connect($host, $usuario, $senha);
$db = mysql_select_db($bancoDados);

# Realiza consulta no banco de dados.
$pessoas = mysql_query('SELECT * FROM viagens');

# Monta o HTML dinamicamente com os dados retornados da consulta.
$html = '
<table border="1">
    <tr>
        <td>Nome</td>
    </tr>';

    while ($pessoa = mysql_fetch_array($pessoas))
    {
        $html .= '
        <tr>
            <td>'.$pessoa['nome'].'</td>
        </tr>';
    }

$html .='
</table>';
 
# Converte o HTML para PDF.
try
{
    $html2pdf = new HTML2PDF('P', 'A4', 'pt', true, 'UTF-8', 2);
     
    # Passamos o html que queremos converte.
    $html2pdf->writeHTML($html); 
     
    /* Exibe o PDF:
     * 1º parâmetro: Nome do arquivo PDF. O nome que você quer dar ao pdf gerado. 
     * 2º parâmetro: Tipo de saída: 
                     I: Abre o PDF gerado no navegador. 
                     D: Abre a janela para você realizar o download do PDF. 
                     F: Salva o PDF em alguma pasta do servidor. */
    $html2pdf->Output('exemploDadosMysql.pdf', 'I');
}
catch(HTML2PDF_exception $e) 
{ 
    echo $e; 
}


}

?>
	
	

	
	
		<?php
	

		$this->display('_Footer.tpl.php');
?>