<?php
/** @package    SEFRASDOACAO::Controller */

/** import supporting libraries */
require_once("AppBaseController.php");
require_once("Model/Itemdoado.php");

/**
 * ItemdoadoController is the controller class for the Itemdoado object.  The
 * controller is responsible for processing input from the user, reading/updating
 * the model as necessary and displaying the appropriate view.
 *
 * @package SEFRASDOACAO::Controller
 * @author ClassBuilder
 * @version 1.0
 */
class ItemdoadoController extends AppBaseController
{

	/**
	 * Override here for any controller-specific functionality
	 *
	 * @inheritdocs
	 */
	protected function Init()
	{
		parent::Init();

		// TODO: add controller-wide bootstrap code
		
		// TODO: if authentiation is required for this entire controller, for example:
		// $this->RequirePermission(ExampleUser::$PERMISSION_USER,'SecureExample.LoginForm');
	}

	/**
	 * Displays a list view of Itemdoado objects
	 */
	public function ListView()
	{
		$this->Render();
	}

	/**
	 * API Method queries for Itemdoado records and render as JSON
	 */
	public function Query()
	{
		try
		{
			$criteria = new ItemdoadoCriteria();
			
			// TODO: this will limit results based on all properties included in the filter list 
			$filter = RequestUtil::Get('filter');
			if ($filter) $criteria->AddFilter(
				new CriteriaFilter('Iditemdoado,Iddoacao,Idproduto,Descricao,Quantidade,Unidademedida,Valor'
				, '%'.$filter.'%')
			);

			// TODO: this is generic query filtering based only on criteria properties
			foreach (array_keys($_REQUEST) as $prop)
			{
				$prop_normal = ucfirst($prop);
				$prop_equals = $prop_normal.'_Equals';

				if (property_exists($criteria, $prop_normal))
				{
					$criteria->$prop_normal = RequestUtil::Get($prop);
				}
				elseif (property_exists($criteria, $prop_equals))
				{
					// this is a convenience so that the _Equals suffix is not needed
					$criteria->$prop_equals = RequestUtil::Get($prop);
				}
			}

			$output = new stdClass();

			// if a sort order was specified then specify in the criteria
 			$output->orderBy = RequestUtil::Get('orderBy');
 			$output->orderDesc = RequestUtil::Get('orderDesc') != '';
 			if ($output->orderBy) $criteria->SetOrder($output->orderBy, $output->orderDesc);

			$page = RequestUtil::Get('page');

			if ($page != '')
			{
				// if page is specified, use this instead (at the expense of one extra count query)
				$pagesize = $this->GetDefaultPageSize();

				$itemdoados = $this->Phreezer->Query('Itemdoado',$criteria)->GetDataPage($page, $pagesize);
				$output->rows = $itemdoados->ToObjectArray(true,$this->SimpleObjectParams());
				$output->totalResults = $itemdoados->TotalResults;
				$output->totalPages = $itemdoados->TotalPages;
				$output->pageSize = $itemdoados->PageSize;
				$output->currentPage = $itemdoados->CurrentPage;
			}
			else
			{
				// return all results
				$itemdoados = $this->Phreezer->Query('Itemdoado',$criteria);
				$output->rows = $itemdoados->ToObjectArray(true, $this->SimpleObjectParams());
				$output->totalResults = count($output->rows);
				$output->totalPages = 1;
				$output->pageSize = $output->totalResults;
				$output->currentPage = 1;
			}


			$this->RenderJSON($output, $this->JSONPCallback());
		}
		catch (Exception $ex)
		{
			$this->RenderExceptionJSON($ex);
		}
	}

	/**
	 * API Method retrieves a single Itemdoado record and render as JSON
	 */
	public function Read()
	{
		try
		{
			$pk = $this->GetRouter()->GetUrlParam('iditemdoado');
			$itemdoado = $this->Phreezer->Get('Itemdoado',$pk);
			$this->RenderJSON($itemdoado, $this->JSONPCallback(), true, $this->SimpleObjectParams());
		}
		catch (Exception $ex)
		{
			$this->RenderExceptionJSON($ex);
		}
	}

	/**
	 * API Method inserts a new Itemdoado record and render response as JSON
	 */
	public function Create()
	{
		try
		{
						
			$json = json_decode(RequestUtil::GetBody());

			if (!$json)
			{
				throw new Exception('The request body does not contain valid JSON');
			}

			$itemdoado = new Itemdoado($this->Phreezer);

			// TODO: any fields that should not be inserted by the user should be commented out

			// this is an auto-increment.  uncomment if updating is allowed
			// $itemdoado->Iditemdoado = $this->SafeGetVal($json, 'iditemdoado');

			$itemdoado->Iddoacao = $this->SafeGetVal($json, 'iddoacao');
			$itemdoado->Idproduto = $this->SafeGetVal($json, 'idproduto');
			$itemdoado->Descricao = $this->SafeGetVal($json, 'descricao');
			$itemdoado->Quantidade = $this->SafeGetVal($json, 'quantidade');
			$itemdoado->Unidademedida = $this->SafeGetVal($json, 'unidademedida');
			$itemdoado->Valor = $this->SafeGetVal($json, 'valor');

			$itemdoado->Validate();
			$errors = $itemdoado->GetValidationErrors();

			if (count($errors) > 0)
			{
				$this->RenderErrorJSON('Please check the form for errors',$errors);
			}
			else
			{
				$itemdoado->Save();
				$this->RenderJSON($itemdoado, $this->JSONPCallback(), true, $this->SimpleObjectParams());
			}

		}
		catch (Exception $ex)
		{
			$this->RenderExceptionJSON($ex);
		}
	}

	/**
	 * API Method updates an existing Itemdoado record and render response as JSON
	 */
	public function Update()
	{
		try
		{
						
			$json = json_decode(RequestUtil::GetBody());

			if (!$json)
			{
				throw new Exception('The request body does not contain valid JSON');
			}

			$pk = $this->GetRouter()->GetUrlParam('iditemdoado');
			$itemdoado = $this->Phreezer->Get('Itemdoado',$pk);

			// TODO: any fields that should not be updated by the user should be commented out

			// this is a primary key.  uncomment if updating is allowed
			// $itemdoado->Iditemdoado = $this->SafeGetVal($json, 'iditemdoado', $itemdoado->Iditemdoado);

			$itemdoado->Iddoacao = $this->SafeGetVal($json, 'iddoacao', $itemdoado->Iddoacao);
			$itemdoado->Idproduto = $this->SafeGetVal($json, 'idproduto', $itemdoado->Idproduto);
			$itemdoado->Descricao = $this->SafeGetVal($json, 'descricao', $itemdoado->Descricao);
			$itemdoado->Quantidade = $this->SafeGetVal($json, 'quantidade', $itemdoado->Quantidade);
			$itemdoado->Unidademedida = $this->SafeGetVal($json, 'unidademedida', $itemdoado->Unidademedida);
			$itemdoado->Valor = $this->SafeGetVal($json, 'valor', $itemdoado->Valor);

			$itemdoado->Validate();
			$errors = $itemdoado->GetValidationErrors();

			if (count($errors) > 0)
			{
				$this->RenderErrorJSON('Please check the form for errors',$errors);
			}
			else
			{
				$itemdoado->Save();
				$this->RenderJSON($itemdoado, $this->JSONPCallback(), true, $this->SimpleObjectParams());
			}


		}
		catch (Exception $ex)
		{


			$this->RenderExceptionJSON($ex);
		}
	}

	/**
	 * API Method deletes an existing Itemdoado record and render response as JSON
	 */
	public function Delete()
	{
		try
		{
						
			// TODO: if a soft delete is prefered, change this to update the deleted flag instead of hard-deleting

			$pk = $this->GetRouter()->GetUrlParam('iditemdoado');
			$itemdoado = $this->Phreezer->Get('Itemdoado',$pk);

			$itemdoado->Delete();

			$output = new stdClass();

			$this->RenderJSON($output, $this->JSONPCallback());

		}
		catch (Exception $ex)
		{
			$this->RenderExceptionJSON($ex);
		}
	}
}

?>
