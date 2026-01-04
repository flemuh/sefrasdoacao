<?php
	$this->assign('title','SEFRASDOACAO | Itemdoados');
	$this->assign('nav','itemdoados');

	$this->display('_Header.tpl2.php');
?>

<script type="text/javascript">
	$LAB.script("scripts/app/itemdoados.js").wait(function(){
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
	<i class="icon-th-list"></i> Itens Doados
	<span id=loader class="loader progress progress-striped active"><span class="bar"></span></span>
	<span class='input-append pull-right searchContainer'>
		<input id='filter' type="text" placeholder="Procurar..." />
		<button class='btn add-on'><i class="icon-search"></i></button>
	</span>
</h1>

	<!-- underscore template for the collection -->
	<script type="text/template" id="itemdoadoCollectionTemplate">
		<table class="collection table table-bordered table-hover">
		<thead>
			<tr>
				<!--<th id="header_Iditemdoado">Id Itemdoado<% if (page.orderBy == 'Iditemdoado') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>-->
				<th id="header_Iddoacao">Id Doacao<% if (page.orderBy == 'Iddoacao') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Idproduto">Id Produto<% if (page.orderBy == 'Idproduto') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Descricao">Descrição<% if (page.orderBy == 'Descricao') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Quantidade">Quantidade<% if (page.orderBy == 'Quantidade') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Unidademedida">Unida de Medida<% if (page.orderBy == 'Unidademedida') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>
				<th id="header_Valor">Valor<% if (page.orderBy == 'Valor') { %> <i class='icon-arrow-<%= page.orderDesc ? 'up' : 'down' %>' /><% } %></th>

			</tr>
		</thead>
		<tbody>
		<% items.each(function(item) { %>
		<!--	<tr id="<%= _.escape(item.get('iditemdoado')) %>">
			<!--	<td><%= _.escape(item.get('iditemdoado') || '') %></td> -->
				<td><%= _.escape(item.get('iddoacao') || '') %></td>
				<td><%= _.escape(item.get('idproduto') || '') %></td>
				<td><%= _.escape(item.get('descricao') || '') %></td>
				<td><%= _.escape(item.get('quantidade') || '') %></td>

				<td><%= _.escape(item.get('unidademedida') || '') %></td>
				<td><%= _.escape(item.get('valor') || '') %></td>

			</tr>
		<% }); %>
		</tbody>
		</table>

		<%=  view.getPaginationHtml(page) %>
	</script>

	<!-- underscore template for the model -->
	<script type="text/template" id="itemdoadoModelTemplate">
		<form class="form-horizontal" onsubmit="return false;">
			<fieldset>
				<div id="iditemdoadoInputContainer" class="control-group">
					<label class="control-label" for="iditemdoado">Id Item Doado</label>
					<div class="controls inline-inputs">
						<span class="input-xlarge uneditable-input" id="iditemdoado"><%= _.escape(item.get('iditemdoado') || '') %></span>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="iddoacaoInputContainer" class="control-group">
					<label class="control-label" for="iddoacao">Id Doacao</label>
					<div class="controls inline-inputs">
						<select id="iddoacao" name="iddoacao"></select>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="idprodutoInputContainer" class="control-group">
					<label class="control-label" for="idproduto">Id Produto</label>
					<div class="controls inline-inputs">
						<select id="idproduto" name="idproduto"></select>
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="descricaoInputContainer" class="control-group">
					<label class="control-label" for="descricao">Descrição</label>
					<div class="controls inline-inputs">
						<input type="text" class="input-xlarge" id="descricao" placeholder="Descricao" value="<%= _.escape(item.get('descricao') || '') %>">
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="quantidadeInputContainer" class="control-group">
					<label class="control-label" for="quantidade">Quantidade</label>
					<div class="controls inline-inputs">
						<input type="text" class="input-xlarge" id="quantidade" placeholder="Quantidade" value="<%= _.escape(item.get('quantidade') || '') %>">
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="unidademedidaInputContainer" class="control-group">
					<label class="control-label" for="unidademedida">Unida de medida</label>
					<div class="controls inline-inputs">
						<input type="text" class="input-xlarge" id="unidademedida" placeholder="Unidademedida" value="<%= _.escape(item.get('unidademedida') || '') %>">
						<span class="help-inline"></span>
					</div>
				</div>
				<div id="valorInputContainer" class="control-group">
					<label class="control-label" for="valor">Valor</label>
					<div class="controls inline-inputs">
						<input type="text" class="input-xlarge" id="valor" placeholder="Valor" value="<%= _.escape(item.get('valor') || '') %>">
						<span class="help-inline"></span>
					</div>
				</div>
			</fieldset>
		</form>

		<!-- delete button is is a separate form to prevent enter key from triggering a delete -->
		<form id="deleteItemdoadoButtonContainer" class="form-horizontal" onsubmit="return false;">
			<fieldset>
				<div class="control-group">
					<label class="control-label"></label>
					<div class="controls">
						<button id="deleteItemdoadoButton" class="btn btn-mini btn-danger"><i class="icon-trash icon-white"></i> Delete Itemdoado</button>
						<span id="confirmDeleteItemdoadoContainer" class="hide">
							<button id="cancelDeleteItemdoadoButton" class="btn btn-mini">Cancel</button>
							<button id="confirmDeleteItemdoadoButton" class="btn btn-mini btn-danger">Confirm</button>
						</span>
					</div>
				</div>
			</fieldset>
		</form>
	</script>

	<!-- modal edit dialog -->
	<div class="modal hide fade" id="itemdoadoDetailDialog">
		<div class="modal-header">
			<a class="close" data-dismiss="modal">&times;</a>
			<h3>
				<i class="icon-edit"></i>Item Doado
				<span id="modelLoader" class="loader progress progress-striped active"><span class="bar"></span></span>
			</h3>
		</div>
		<div class="modal-body">
			<div id="modelAlert"></div>
			<div id="itemdoadoModelContainer"></div>
		</div>
		<div class="modal-footer">
			<button class="btn" data-dismiss="modal" >Cancelar</button>
			<button id="saveItemdoadoButton" class="btn btn-primary">Salvar</button>
		</div>
	</div>

	<div id="collectionAlert"></div>
	
	<div id="itemdoadoCollectionContainer" class="collectionContainer">
	</div>

	<p id="newButtonContainer" class="buttonContainer">
		<button id="newItemdoadoButton" class="btn btn-primary">Adicionar Item Doado</button>
	</p>

</div> <!-- /container -->

<?php
	$this->display('_Footer.tpl.php');
?>
