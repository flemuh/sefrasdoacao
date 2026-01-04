<?php
/** @package    Sefrasdoacao::Reporter */

/** import supporting libraries */
require_once("verysimple/Phreeze/Reporter.php");

/**
 * This is an example Reporter based on the Doacao object.  The reporter object
 * allows you to run arbitrary queries that return data which may or may not fith within
 * the data access API.  This can include aggregate data or subsets of data.
 *
 * Note that Reporters are read-only and cannot be used for saving data.
 *
 * @package Sefrasdoacao::Model::DAO
 * @author ClassBuilder
 * @version 1.0
 */
class DoacaoReporter extends Reporter
{

	// the properties in this class must match the columns returned by GetCustomQuery().
	// 'CustomFieldExample' is an example that is not part of the `doacao` table
	public $CustomFieldExample;

	public $Iddoacao;
	public $Iddoador;
	public $Idatendente;
	public $Dataatendimento;
	public $Dataretirada;
	public $Enderecoretirada;
	public $Tamanhodoacao;
	public $Observacao;

	/*
	* GetCustomQuery returns a fully formed SQL statement.  The result columns
	* must match with the properties of this reporter object.
	*
	* @see Reporter::GetCustomQuery
	* @param Criteria $criteria
	* @return string SQL statement
	*/
	static function GetCustomQuery($criteria)
	{
		$sql = "select
			'custom value here...' as CustomFieldExample
			,`doacao`.`IDDoacao` as Iddoacao
			,`doacao`.`IDDoador` as Iddoador
			,`doacao`.`IDAtendente` as Idatendente
			,`doacao`.`DataAtendimento` as Dataatendimento
			,`doacao`.`DataRetirada` as Dataretirada
			,`doacao`.`EnderecoRetirada` as Enderecoretirada
			,`doacao`.`TamanhoDoacao` as Tamanhodoacao
			,`doacao`.`Observacao` as Observacao
		from `doacao`";

		// the criteria can be used or you can write your own custom logic.
		// be sure to escape any user input with $criteria->Escape()
		$sql .= $criteria->GetWhere();
		$sql .= $criteria->GetOrder();

		return $sql;
	}
	
	/*
	* GetCustomCountQuery returns a fully formed SQL statement that will count
	* the results.  This query must return the correct number of results that
	* GetCustomQuery would, given the same criteria
	*
	* @see Reporter::GetCustomCountQuery
	* @param Criteria $criteria
	* @return string SQL statement
	*/
	static function GetCustomCountQuery($criteria)
	{
		$sql = "select count(1) as counter from `doacao`";

		// the criteria can be used or you can write your own custom logic.
		// be sure to escape any user input with $criteria->Escape()
		$sql .= $criteria->GetWhere();

		return $sql;
	}
}

?>