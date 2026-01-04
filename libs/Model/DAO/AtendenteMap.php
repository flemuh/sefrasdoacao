<?php
/** @package    Sefrasdoacao::Model::DAO */

/** import supporting libraries */
require_once("verysimple/Phreeze/IDaoMap.php");
require_once("verysimple/Phreeze/IDaoMap2.php");

/**
 * AtendenteMap is a static class with functions used to get FieldMap and KeyMap information that
 * is used by Phreeze to map the AtendenteDAO to the atendente datastore.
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
class AtendenteMap implements IDaoMap, IDaoMap2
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
			self::$FM["Idatendente"] = new FieldMap("Idatendente","atendente","IDAtendente",true,FM_TYPE_INT,11,null,true);
			self::$FM["Nome"] = new FieldMap("Nome","atendente","Nome",false,FM_TYPE_VARCHAR,20,null,false);
			self::$FM["Nivel"] = new FieldMap("Nivel","atendente","Nivel",false,FM_TYPE_INT,11,null,false);
			self::$FM["Usuario"] = new FieldMap("Usuario","atendente","Usuario",false,FM_TYPE_VARCHAR,200,null,false);
			self::$FM["Senha"] = new FieldMap("Senha","atendente","Senha",false,FM_TYPE_VARCHAR,100,null,false);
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
			self::$KM["FK_Doacao_Atendente"] = new KeyMap("FK_Doacao_Atendente", "Idatendente", "Doacao", "Idatendente", KM_TYPE_ONETOMANY, KM_LOAD_LAZY);  // use KM_LOAD_EAGER with caution here (one-to-one relationships only)
		}
		return self::$KM;
	}

}

?>