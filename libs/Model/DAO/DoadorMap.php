<?php
/** @package    Sefrasdoacao::Model::DAO */

/** import supporting libraries */
require_once("verysimple/Phreeze/IDaoMap.php");
require_once("verysimple/Phreeze/IDaoMap2.php");

/**
 * DoadorMap is a static class with functions used to get FieldMap and KeyMap information that
 * is used by Phreeze to map the DoadorDAO to the doador datastore.
 *
 * WARNING: THIS IS AN AUTO-GENERATED FILE
 *
 * This file should generally not be edited by hand except in special circumstances.
 * You can override the default fetching strategies for KeyMaps in _config.php.
 * Leaving this file alone will allow easy re-generation of all DAOs in the event of schema changes
 *
 * @package Sefrasdoacao::Model::DAO
 * @author ClassBuilder
 * @version 1.0
 */
class DoadorMap implements IDaoMap, IDaoMap2
{

	private static $KM;
	private static $FM;
	
	/**
	 * {@inheritdoc}
	 */
	public static function AddMap($property,FieldMap $map)
	{
		self::GetFieldMaps();
		self::$FM[$property] = $map;
	}
	
	/**
	 * {@inheritdoc}
	 */
	public static function SetFetchingStrategy($property,$loadType)
	{
		self::GetKeyMaps();
		self::$KM[$property]->LoadType = $loadType;
	}

	/**
	 * {@inheritdoc}
	 */
	public static function GetFieldMaps()
	{
		if (self::$FM == null)
		{
			self::$FM = Array();
			self::$FM["Iddoador"] = new FieldMap("Iddoador","doador","IDDoador",true,FM_TYPE_INT,11,null,true);
			self::$FM["Nome"] = new FieldMap("Nome","doador","Nome",false,FM_TYPE_VARCHAR,200,null,false);
			self::$FM["Datanascimento"] = new FieldMap("Datanascimento","doador","DataNascimento",false,FM_TYPE_DATE,null,null,false);
			self::$FM["Telefone"] = new FieldMap("Telefone","doador","Telefone",false,FM_TYPE_VARCHAR,30,null,false);
			self::$FM["Telefoneopcional"] = new FieldMap("Telefoneopcional","doador","TelefoneOpcional",false,FM_TYPE_VARCHAR,30,null,false);
			self::$FM["Email"] = new FieldMap("Email","doador","Email",false,FM_TYPE_VARCHAR,100,null,false);
			self::$FM["Rua"] = new FieldMap("Rua","doador","Rua",false,FM_TYPE_VARCHAR,150,null,false);
			self::$FM["Bairro"] = new FieldMap("Bairro","doador","Bairro",false,FM_TYPE_VARCHAR,20,null,false);
			self::$FM["Numero"] = new FieldMap("Numero","doador","Numero",false,FM_TYPE_SMALLINT,6,null,false);
			self::$FM["Cep"] = new FieldMap("Cep","doador","CEP",false,FM_TYPE_INT,11,null,false);
			self::$FM["Cidade"] = new FieldMap("Cidade","doador","Cidade",false,FM_TYPE_VARCHAR,30,null,false);
		}
		return self::$FM;
	}

	/**
	 * {@inheritdoc}
	 */
	public static function GetKeyMaps()
	{
		if (self::$KM == null)
		{
			self::$KM = Array();
			self::$KM["FK_Doacao_Doador"] = new KeyMap("FK_Doacao_Doador", "Iddoador", "Doacao", "Iddoador", KM_TYPE_ONETOMANY, KM_LOAD_LAZY);  // use KM_LOAD_EAGER with caution here (one-to-one relationships only)
		}
		return self::$KM;
	}

}

?>