<?php
/** @package    Sefrasdoacao::Model::DAO */

/** import supporting libraries */
require_once("verysimple/Phreeze/Criteria.php");

/**
 * DoadorCriteria allows custom querying for the Doador object.
 *
 * WARNING: THIS IS AN AUTO-GENERATED FILE
 *
 * This file should generally not be edited by hand except in special circumstances.
 * Add any custom business logic to the ModelCriteria class which is extended from this class.
 * Leaving this file alone will allow easy re-generation of all DAOs in the event of schema changes
 *
 * @inheritdocs
 * @package Sefrasdoacao::Model::DAO
 * @author ClassBuilder
 * @version 1.0
 */
class DoadorCriteriaDAO extends Criteria
{

	public $Iddoador_Equals;
	public $Iddoador_NotEquals;
	public $Iddoador_IsLike;
	public $Iddoador_IsNotLike;
	public $Iddoador_BeginsWith;
	public $Iddoador_EndsWith;
	public $Iddoador_GreaterThan;
	public $Iddoador_GreaterThanOrEqual;
	public $Iddoador_LessThan;
	public $Iddoador_LessThanOrEqual;
	public $Iddoador_In;
	public $Iddoador_IsNotEmpty;
	public $Iddoador_IsEmpty;
	public $Iddoador_BitwiseOr;
	public $Iddoador_BitwiseAnd;
	public $Nome_Equals;
	public $Nome_NotEquals;
	public $Nome_IsLike;
	public $Nome_IsNotLike;
	public $Nome_BeginsWith;
	public $Nome_EndsWith;
	public $Nome_GreaterThan;
	public $Nome_GreaterThanOrEqual;
	public $Nome_LessThan;
	public $Nome_LessThanOrEqual;
	public $Nome_In;
	public $Nome_IsNotEmpty;
	public $Nome_IsEmpty;
	public $Nome_BitwiseOr;
	public $Nome_BitwiseAnd;
	public $Datanascimento_Equals;
	public $Datanascimento_NotEquals;
	public $Datanascimento_IsLike;
	public $Datanascimento_IsNotLike;
	public $Datanascimento_BeginsWith;
	public $Datanascimento_EndsWith;
	public $Datanascimento_GreaterThan;
	public $Datanascimento_GreaterThanOrEqual;
	public $Datanascimento_LessThan;
	public $Datanascimento_LessThanOrEqual;
	public $Datanascimento_In;
	public $Datanascimento_IsNotEmpty;
	public $Datanascimento_IsEmpty;
	public $Datanascimento_BitwiseOr;
	public $Datanascimento_BitwiseAnd;
	public $Telefone_Equals;
	public $Telefone_NotEquals;
	public $Telefone_IsLike;
	public $Telefone_IsNotLike;
	public $Telefone_BeginsWith;
	public $Telefone_EndsWith;
	public $Telefone_GreaterThan;
	public $Telefone_GreaterThanOrEqual;
	public $Telefone_LessThan;
	public $Telefone_LessThanOrEqual;
	public $Telefone_In;
	public $Telefone_IsNotEmpty;
	public $Telefone_IsEmpty;
	public $Telefone_BitwiseOr;
	public $Telefone_BitwiseAnd;
	public $Telefoneopcional_Equals;
	public $Telefoneopcional_NotEquals;
	public $Telefoneopcional_IsLike;
	public $Telefoneopcional_IsNotLike;
	public $Telefoneopcional_BeginsWith;
	public $Telefoneopcional_EndsWith;
	public $Telefoneopcional_GreaterThan;
	public $Telefoneopcional_GreaterThanOrEqual;
	public $Telefoneopcional_LessThan;
	public $Telefoneopcional_LessThanOrEqual;
	public $Telefoneopcional_In;
	public $Telefoneopcional_IsNotEmpty;
	public $Telefoneopcional_IsEmpty;
	public $Telefoneopcional_BitwiseOr;
	public $Telefoneopcional_BitwiseAnd;
	public $Email_Equals;
	public $Email_NotEquals;
	public $Email_IsLike;
	public $Email_IsNotLike;
	public $Email_BeginsWith;
	public $Email_EndsWith;
	public $Email_GreaterThan;
	public $Email_GreaterThanOrEqual;
	public $Email_LessThan;
	public $Email_LessThanOrEqual;
	public $Email_In;
	public $Email_IsNotEmpty;
	public $Email_IsEmpty;
	public $Email_BitwiseOr;
	public $Email_BitwiseAnd;
	public $Rua_Equals;
	public $Rua_NotEquals;
	public $Rua_IsLike;
	public $Rua_IsNotLike;
	public $Rua_BeginsWith;
	public $Rua_EndsWith;
	public $Rua_GreaterThan;
	public $Rua_GreaterThanOrEqual;
	public $Rua_LessThan;
	public $Rua_LessThanOrEqual;
	public $Rua_In;
	public $Rua_IsNotEmpty;
	public $Rua_IsEmpty;
	public $Rua_BitwiseOr;
	public $Rua_BitwiseAnd;
	public $Bairro_Equals;
	public $Bairro_NotEquals;
	public $Bairro_IsLike;
	public $Bairro_IsNotLike;
	public $Bairro_BeginsWith;
	public $Bairro_EndsWith;
	public $Bairro_GreaterThan;
	public $Bairro_GreaterThanOrEqual;
	public $Bairro_LessThan;
	public $Bairro_LessThanOrEqual;
	public $Bairro_In;
	public $Bairro_IsNotEmpty;
	public $Bairro_IsEmpty;
	public $Bairro_BitwiseOr;
	public $Bairro_BitwiseAnd;
	public $Numero_Equals;
	public $Numero_NotEquals;
	public $Numero_IsLike;
	public $Numero_IsNotLike;
	public $Numero_BeginsWith;
	public $Numero_EndsWith;
	public $Numero_GreaterThan;
	public $Numero_GreaterThanOrEqual;
	public $Numero_LessThan;
	public $Numero_LessThanOrEqual;
	public $Numero_In;
	public $Numero_IsNotEmpty;
	public $Numero_IsEmpty;
	public $Numero_BitwiseOr;
	public $Numero_BitwiseAnd;
	public $Cep_Equals;
	public $Cep_NotEquals;
	public $Cep_IsLike;
	public $Cep_IsNotLike;
	public $Cep_BeginsWith;
	public $Cep_EndsWith;
	public $Cep_GreaterThan;
	public $Cep_GreaterThanOrEqual;
	public $Cep_LessThan;
	public $Cep_LessThanOrEqual;
	public $Cep_In;
	public $Cep_IsNotEmpty;
	public $Cep_IsEmpty;
	public $Cep_BitwiseOr;
	public $Cep_BitwiseAnd;
	public $Cidade_Equals;
	public $Cidade_NotEquals;
	public $Cidade_IsLike;
	public $Cidade_IsNotLike;
	public $Cidade_BeginsWith;
	public $Cidade_EndsWith;
	public $Cidade_GreaterThan;
	public $Cidade_GreaterThanOrEqual;
	public $Cidade_LessThan;
	public $Cidade_LessThanOrEqual;
	public $Cidade_In;
	public $Cidade_IsNotEmpty;
	public $Cidade_IsEmpty;
	public $Cidade_BitwiseOr;
	public $Cidade_BitwiseAnd;

}

?>