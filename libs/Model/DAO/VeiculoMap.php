<?php
/** @package    Sefrasdoacao::Model::DAO */

/** import supporting libraries */
require_once("verysimple/Phreeze/IDaoMap.php");
require_once("verysimple/Phreeze/IDaoMap2.php");

/**
 * VeiculoMap is a static class with functions used to get FieldMap and KeyMap information that
 * is used by Phreeze to map the VeiculoDAO to the veiculo datastore.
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
class VeiculoMap implements IDaoMap, IDaoMap2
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
			self::$FM["Idveiculo"] = new FieldMap("Idveiculo","veiculo","IDVeiculo",true,FM_TYPE_INT,11,null,true);
			self::$FM["Placa"] = new FieldMap("Placa","veiculo","Placa",false,FM_TYPE_CHAR,8,null,false);
			self::$FM["Modelo"] = new FieldMap("Modelo","veiculo","Modelo",false,FM_TYPE_VARCHAR,20,null,false);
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
			self::$KM["FK_Viagem_Veiculo"] = new KeyMap("FK_Viagem_Veiculo", "Idveiculo", "Viagem", "Idveiculo", KM_TYPE_ONETOMANY, KM_LOAD_LAZY);  // use KM_LOAD_EAGER with caution here (one-to-one relationships only)
		}
		return self::$KM;
	}

}

?>