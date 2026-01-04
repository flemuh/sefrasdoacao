<?php
/** @package    SEFRASDOACAO::Controller */

/** import supporting libraries */
require_once("AppBaseController.php");
require_once("Model/Doador.php");

/**
 * DoadorController is the controller class for the Doador object.  The
 * controller is responsible for processing input from the user, reading/updating
 * the model as necessary and displaying the appropriate view.
 *
 * @package SEFRASDOACAO::Controller
 * @author ClassBuilder
 * @version 1.0
 */
class DoadorController extends AppBaseController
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
	 * Displays a list view of Doador objects
	 */
	public function ListView()
	{
		$this->Render();
	}

	/**
	 * API Method queries for Doador records and render as JSON
	 */
	public function Query()
	{
		try
		{
			$criteria = new DoadorCriteria();
			
			// TODO: this will limit results based on all properties included in the filter list 
			$filter = RequestUtil::Get('filter');
			if ($filter) $criteria->AddFilter(
				new CriteriaFilter('Iddoador,Nome,Datanascimento,Telefone,Telefoneopcional,Email,Rua,Bairro,Numero,Cep,Cidade'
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

				$doadors = $this->Phreezer->Query('Doador',$criteria)->GetDataPage($page, $pagesize);
				$output->rows = $doadors->ToObjectArray(true,$this->SimpleObjectParams());
				$output->totalResults = $doadors->TotalResults;
				$output->totalPages = $doadors->TotalPages;
				$output->pageSize = $doadors->PageSize;
				$output->currentPage = $doadors->CurrentPage;
			}
			else
			{
				// return all results
				$doadors = $this->Phreezer->Query('Doador',$criteria);
				$output->rows = $doadors->ToObjectArray(true, $this->SimpleObjectParams());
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
	 * API Method retrieves a single Doador record and render as JSON
	 */
	public function Read()
	{
		try
		{
			$pk = $this->GetRouter()->GetUrlParam('iddoador');
			$doador = $this->Phreezer->Get('Doador',$pk);
			$this->RenderJSON($doador, $this->JSONPCallback(), true, $this->SimpleObjectParams());
		}
		catch (Exception $ex)
		{
			$this->RenderExceptionJSON($ex);
		}
	}

	/**
	 * API Method inserts a new Doador record and render response as JSON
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

			$doador = new Doador($this->Phreezer);

			// TODO: any fields that should not be inserted by the user should be commented out

			// this is an auto-increment.  uncomment if updating is allowed
			// $doador->Iddoador = $this->SafeGetVal($json, 'iddoador');

			$doador->Nome = $this->SafeGetVal($json, 'nome');
			$doador->Datanascimento = date('Y-m-d H:i:s',strtotime($this->SafeGetVal($json, 'datanascimento')));
			$doador->Telefone = $this->SafeGetVal($json, 'telefone');
			$doador->Telefoneopcional = $this->SafeGetVal($json, 'telefoneopcional');
			$doador->Email = $this->SafeGetVal($json, 'email');
			$doador->Rua = $this->SafeGetVal($json, 'rua');
			$doador->Bairro = $this->SafeGetVal($json, 'bairro');
			$doador->Numero = $this->SafeGetVal($json, 'numero');
			$doador->Cep = $this->SafeGetVal($json, 'cep');
			$doador->Cidade = $this->SafeGetVal($json, 'cidade');

			$doador->Validate();
			$errors = $doador->GetValidationErrors();

			if (count($errors) > 0)
			{
				$this->RenderErrorJSON('Please check the form for errors',$errors);
			}
			else
			{
				$doador->Save();
				$this->RenderJSON($doador, $this->JSONPCallback(), true, $this->SimpleObjectParams());
			}

		}
		catch (Exception $ex)
		{
			$this->RenderExceptionJSON($ex);
		}
	}

	/**
	 * API Method updates an existing Doador record and render response as JSON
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

			$pk = $this->GetRouter()->GetUrlParam('iddoador');
			$doador = $this->Phreezer->Get('Doador',$pk);

			// TODO: any fields that should not be updated by the user should be commented out

			// this is a primary key.  uncomment if updating is allowed
			// $doador->Iddoador = $this->SafeGetVal($json, 'iddoador', $doador->Iddoador);

			$doador->Nome = $this->SafeGetVal($json, 'nome', $doador->Nome);
			$doador->Datanascimento = date('Y-m-d H:i:s',strtotime($this->SafeGetVal($json, 'datanascimento', $doador->Datanascimento)));
			$doador->Telefone = $this->SafeGetVal($json, 'telefone', $doador->Telefone);
			$doador->Telefoneopcional = $this->SafeGetVal($json, 'telefoneopcional', $doador->Telefoneopcional);
			$doador->Email = $this->SafeGetVal($json, 'email', $doador->Email);
			$doador->Rua = $this->SafeGetVal($json, 'rua', $doador->Rua);
			$doador->Bairro = $this->SafeGetVal($json, 'bairro', $doador->Bairro);
			$doador->Numero = $this->SafeGetVal($json, 'numero', $doador->Numero);
			$doador->Cep = $this->SafeGetVal($json, 'cep', $doador->Cep);
			$doador->Cidade = $this->SafeGetVal($json, 'cidade', $doador->Cidade);

			$doador->Validate();
			$errors = $doador->GetValidationErrors();

			if (count($errors) > 0)
			{
				$this->RenderErrorJSON('Please check the form for errors',$errors);
			}
			else
			{
				$doador->Save();
				$this->RenderJSON($doador, $this->JSONPCallback(), true, $this->SimpleObjectParams());
			}


		}
		catch (Exception $ex)
		{


			$this->RenderExceptionJSON($ex);
		}
	}

	/**
	 * API Method deletes an existing Doador record and render response as JSON
	 */
	public function Delete()
	{
		try
		{
						
			// TODO: if a soft delete is prefered, change this to update the deleted flag instead of hard-deleting

			$pk = $this->GetRouter()->GetUrlParam('iddoador');
			$doador = $this->Phreezer->Get('Doador',$pk);

			$doador->Delete();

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
