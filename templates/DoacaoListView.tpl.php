<?php
	$this->assign('title','SEFRASDOACAO | Doacaos');
	$this->assign('nav','doacaos');

	$this->display('_Header.tpl2.php');
?>

<script type="text/javascript">
	$LAB.script("scripts/app/doacaos.js").wait(function(){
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
	<i class="icon-th-list"></i> Doacões
	<span id=loader class="loader progress progress-striped active"><span class="bar"></span></span>
	<span class='input-append pull-right searchContainer'>
		<input id='filter' type="text" placeholder="Procurar..." />
		<button class='btn add-on'><i class="icon-search"></i></button>
	</span>
</h1>

	<!-- underscore template for the collection -->
	<script type="text/template" id="doacaoCollectionTemplate">
		<table class="collection table table-bordered table-hover">
		<thead>
			<tr>
			<!--	<th id="header_Iddoacao">Iddoacao<% if (page.orderBy == 'Iddoacao') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th> -->
				<th id="header_Iddoador">Id Doador<% if (page.orderBy == 'Iddoador') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Idatendente">Id Atendente<% if (page.orderBy == 'Idatendente') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Dataatendimento">Data Atendimento<% if (page.orderBy == 'Dataatendimento') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Dataretirada">Data Retirada<% if (page.orderBy == 'Dataretirada') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>

				<th id="header_Enderecoretirada">Endereço Retirada<% if (page.orderBy == 'Enderecoretirada') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Tamanhodoacao">Tamanho Doação<% if (page.orderBy == 'Tamanhodoacao') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Observacao">Observação<% if (page.orderBy == 'Observacao') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>

			</tr>
		</thead>
		<tbody>
		<% items.each(function(item) { %>
			<tr id="<%= _.escape(item.get('iddoacao')) %>">
			<!--	<td><%= _.escape(item.get('iddoacao') || '') %></td>-->
				<td><%= _.escape(item.get('iddoador') || '') %></td>
				<td><%= _.escape(item.get('idatendente') || '') %></td>
				<td><%if (item.get('dataatendimento')) { %><%= _date(app.parseDate(item.get('dataatendimento'))).format('MMM D, YYYY') %><% } else { %>NULL<% } %></td>
				<td><%if (item.get('dataretirada')) { %><%= _date(app.parseDate(item.get('dataretirada'))).format('MMM D, YYYY') %><% } else { %>NULL<% } %></td>

				<td><%= _.escape(item.get('enderecoretirada') || '') %></td>
				<td><%= _.escape(item.get('tamanhodoacao') || '') %></td>
				<td><%= _.escape(item.get('observacao') || '') %></td>

			</tr>
		<% }); %>
		</tbody>
		</table>

		<%=  view.getPaginationHtml(page) %>
	</script>

	<!-- underscore template for the model -->
	<script type="text/template" id="doacaoModelTemplate">
		<form class="form-horizontal" onsubmit="return false;">
			<fieldset>
				<div id="iddoacaoInputContainer" class="control-group">
					<label class="control-label" for="iddoacao">Id Doacao</label>
					<div class="controls inline-inputs">
						<span class="input-xlarge uneditable-input" id="iddoacao"><%= _.escape(item.get('iddoacao') || '') %></span>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="iddoadorInputContainer" class="control-group">
					<label class="control-label" for="iddoador">Id Doador</label>
					<div class="controls inline-inputs">
						<select id="iddoador" name="iddoador"></select>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="idatendenteInputContainer" class="control-group">
					<label class="control-label" for="idatendente">Id Atendente</label>
					<div class="controls inline-inputs">
						<select id="idatendente" name="idatendente"></select>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="dataatendimentoInputContainer" class="control-group">
					<label class="control-label" for="dataatendimento">Data Atendimento</label>
					<div class="controls inline-inputs">
						<div class="input-append date date-picker" data-date-format="yyyy-mm-dd">
							<input id="dataatendimento" type="text" value="<%= _date(app.parseDate(item.get('dataatendimento'))).format('YYYY-MM-DD') %>" />
							<span class="add-on"><i class="icon-calendar"></i></span>
						</div>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="dataretiradaInputContainer" class="control-group">
					<label class="control-label" for="dataretirada">Data Retirada</label>
					<div class="controls inline-inputs">
						<div class="input-append date date-picker" data-date-format="yyyy-mm-dd">
							<input id="dataretirada" type="text" value="<%= _date(app.parseDate(item.get('dataretirada'))).format('YYYY-MM-DD') %>" />
							<span class="add-on"><i class="icon-calendar"></i></span>
						</div>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="enderecoretiradaInputContainer" class="control-group">
					<label class="control-label" for="enderecoretirada">Endereço Retirada</label>
					<div class="controls inline-inputs">
						<input type="text" class="input-xlarge" id="enderecoretirada" placeholder="Enderecoretirada" value="<%= _.escape(item.get('enderecoretirada') || '') %>">
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="tamanhodoacaoInputContainer" class="control-group">
					<label class="control-label" for="tamanhodoacao">Tamanho Doaço</label>
					<div class="controls inline-inputs">
						<input type="text" class="input-xlarge" id="tamanhodoacao" placeholder="Tamanhodoacao" value="<%= _.escape(item.get('tamanhodoacao') || '') %>">
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="observacaoInputContainer" class="control-group">
					<label class="control-label" for="observacao">Observação</label>
					<div class="controls inline-inputs">
						<input type="text" class="input-xlarge" id="observacao" placeholder="Observacao" value="<%= _.escape(item.get('observacao') || '') %>">
						<span class="help-inline"></span>
					</div>
				</div>
			</fieldset>
		</form>

		<!-- delete button is is a separate form to prevent enter key from triggering a delete -->
		<form id="deleteDoacaoButtonContainer" class="form-horizontal" onsubmit="return false;">
			<fieldset>
				<div class="control-group">
					<label class="control-label"></label>
					<div class="controls">
						<button id="deleteDoacaoButton" class="btn btn-mini btn-danger"><i class="icon-trash icon-white"></i> Delete Doacao</button>
						<span id="confirmDeleteDoacaoContainer" class="hide">
							<button id="cancelDeleteDoacaoButton" class="btn btn-mini">Cancel</button>
							<button id="confirmDeleteDoacaoButton" class="btn btn-mini btn-danger">Confirm</button>
						</span>
					</div>
				</div>
			</fieldset>
		</form>
	</script>

	<!-- modal edit dialog -->
	<div class="modal hide fade" id="doacaoDetailDialog">
		<div class="modal-header">
			<a class="close" data-dismiss="modal">&times;</a>
			<h3>
				<i class="icon-edit"></i>Doacao
				<span id="modelLoader" class="loader progress progress-striped active"><span class="bar"></span></span>
			</h3>
		</div>
		<div class="modal-body">
			<div id="modelAlert"></div>
			<div id="doacaoModelContainer"></div>
		</div>
		<div class="modal-footer">
			<button class="btn" data-dismiss="modal" >Cancelar</button>
			<button id="saveDoacaoButton" class="btn btn-primary">Salvar</button>
		</div>
	</div>

	<div id="collectionAlert"></div>
	
	<div id="doacaoCollectionContainer" class="collectionContainer">
	</div>

	<p id="newButtonContainer" class="buttonContainer">
		<button id="newDoacaoButton" class="btn btn-primary">Adicionar Doaçao</button>
	</p>
				
				<p id="newButtonContainer" class="buttonContainer">
		<button id="RelatorioDoacaoButton" class="btn btn-primary">Relatório Doaçao</button>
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