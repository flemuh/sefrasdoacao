<?php
/** @package    Sefrasdoacao::Model::DAO */

/** import supporting libraries */
require_once("verysimple/Phreeze/IDaoMap.php");
require_once("verysimple/Phreeze/IDaoMap2.php");

/**
 * ItemdoadoMap is a static class with functions used to get FieldMap and KeyMap information that
 * is used by Phreeze to map the ItemdoadoDAO to the itemdoado datastore.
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
class ItemdoadoMap implements IDaoMap, IDaoMap2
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
			self::$FM["Iditemdoado"] = new FieldMap("Iditemdoado","itemdoado","IDItemDoado",true,FM_TYPE_INT,11,null,true);
			self::$FM["Iddoacao"] = new FieldMap("Iddoacao","itemdoado","IDDoacao",false,FM_TYPE_INT,11,null,false);
			self::$FM["Idproduto"] = new FieldMap("Idproduto","itemdoado","IDProduto",false,FM_TYPE_INT,11,null,false);
			self::$FM["Descricao"] = new FieldMap("Descricao","itemdoado","Descricao",false,FM_TYPE_VARCHAR,250,null,false);
			self::$FM["Quantidade"] = new FieldMap("Quantidade","itemdoado","Quantidade",false,FM_TYPE_INT,11,null,false);
			self::$FM["Unidademedida"] = new FieldMap("Unidademedida","itemdoado","UnidadeMedida",false,FM_TYPE_VARCHAR,10,null,false);
			self::$FM["Valor"] = new FieldMap("Valor","itemdoado","Valor",false,FM_TYPE_INT,11,null,false);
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
			self::$KM["FK_ItemDoado_Doacao"] = new KeyMap("FK_ItemDoado_Doacao", "Iddoacao", "Doacao", "Iddoacao", KM_TYPE_MANYTOONE, KM_LOAD_LAZY); // you change to KM_LOAD_EAGER here or (preferrably) make the change in _config.php
			self::$KM["FK_ItemDoado_Produto"] = new KeyMap("FK_ItemDoado_Produto", "Idproduto", "Produto", "Idproduto", KM_TYPE_MANYTOONE, KM_LOAD_LAZY); // you change to KM_LOAD_EAGER here or (preferrably) make the change in _config.php
		}
		return self::$KM;
	}

}

?>