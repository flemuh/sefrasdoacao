<?php
/** @package    Sefrasdoacao::Model::DAO */

/** import supporting libraries */
require_once("verysimple/Phreeze/IDaoMap.php");
require_once("verysimple/Phreeze/IDaoMap2.php");

/**
 * DoacaoMap is a static class with functions used to get FieldMap and KeyMap information that
 * is used by Phreeze to map the DoacaoDAO to the doacao datastore.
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
class DoacaoMap implements IDaoMap, IDaoMap2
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
			self::$FM["Iddoacao"] = new FieldMap("Iddoacao","doacao","IDDoacao",true,FM_TYPE_INT,11,null,true);
			self::$FM["Iddoador"] = new FieldMap("Iddoador","doacao","IDDoador",false,FM_TYPE_INT,11,null,false);
			self::$FM["Idatendente"] = new FieldMap("Idatendente","doacao","IDAtendente",false,FM_TYPE_INT,11,null,false);
			self::$FM["Dataatendimento"] = new FieldMap("Dataatendimento","doacao","DataAtendimento",false,FM_TYPE_DATE,null,null,false);
			self::$FM["Dataretirada"] = new FieldMap("Dataretirada","doacao","DataRetirada",false,FM_TYPE_DATE,null,null,false);
			self::$FM["Enderecoretirada"] = new FieldMap("Enderecoretirada","doacao","EnderecoRetirada",false,FM_TYPE_VARCHAR,100,null,false);
			self::$FM["Tamanhodoacao"] = new FieldMap("Tamanhodoacao","doacao","TamanhoDoacao",false,FM_TYPE_VARCHAR,20,null,false);
			self::$FM["Observacao"] = new FieldMap("Observacao","doacao","Observacao",false,FM_TYPE_VARCHAR,500,null,false);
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
			self::$KM["FK_ItemDoado_Doacao"] = new KeyMap("FK_ItemDoado_Doacao", "Iddoacao", "Itemdoado", "Iddoacao", KM_TYPE_ONETOMANY, KM_LOAD_LAZY);  // use KM_LOAD_EAGER with caution here (one-to-one relationships only)
			self::$KM["FK_Doacao_Atendente"] = new KeyMap("FK_Doacao_Atendente", "Idatendente", "Atendente", "Idatendente", KM_TYPE_MANYTOONE, KM_LOAD_LAZY); // you change to KM_LOAD_EAGER here or (preferrably) make the change in _config.php
			self::$KM["FK_Doacao_Doador"] = new KeyMap("FK_Doacao_Doador", "Iddoador", "Doador", "Iddoador", KM_TYPE_MANYTOONE, KM_LOAD_LAZY); // you change to KM_LOAD_EAGER here or (preferrably) make the change in _config.php
		}
		return self::$KM;
	}

}

?>