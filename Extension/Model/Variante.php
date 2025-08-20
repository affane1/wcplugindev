<?php

namespace FacturaScripts\Plugins\PushWoocommerceProductos\Extension\Model;

use Closure;
use FacturaScripts\Core\Session;
use FacturaScripts\Core\Tools;

/**
 * Para modificar el comportamiento de modelos de otro plugins (o del core)
 * podemos crear una extensión de ese modelo.
 *
 * https://facturascripts.com/publicaciones/extensiones-de-modelos
 */
class Variante
{
    /**
     * WooCommerce variation ID
     * @var int
     */
    public $woo_variation_id;

    /**
     * WooCommerce-specific regular price for this variation
     * @var float
     */
    public $woo_regular_price;

    /**
     * WooCommerce-specific sale price for this variation
     * @var float
     */
    public $woo_sale_price;

    /**
     * WooCommerce-specific SKU for this variation
     * @var string
     */
    public $woo_sku;

    /**
     * Whether to manage stock for this variation in WooCommerce
     * @var bool
     */
    public $woo_manage_stock;

    /**
     * WooCommerce-specific stock quantity for this variation
     * @var int
     */
    public $woo_stock_quantity;

    /**
     * WooCommerce-specific weight for this variation
     * @var float
     */
    public $woo_weight;

    /**
     * JSON-encoded dimensions (length, width, height) for WooCommerce
     * @var string
     */
    public $woo_dimensions;

    /**
     * Variation-specific image URL for WooCommerce
     * @var string
     */
    public $woo_image;

    /**
     * JSON-encoded array of variation attributes for WooCommerce
     * @var string
     */
    public $woo_attributes;

    /**
     * Last synchronization timestamp with WooCommerce
     * @var string
     */
    public $woo_last_update;





    // ***************************************
    // ** Métodos disponibles para extender **
    // ***************************************

    public function clear(): Closure
    {
        return function () {
            // Initialize WooCommerce fields
            $this->woo_variation_id = null;
            $this->woo_regular_price = null;
            $this->woo_sale_price = null;
            $this->woo_sku = null;
            $this->woo_manage_stock = false;
            $this->woo_stock_quantity = null;
            $this->woo_weight = null;
            $this->woo_dimensions = null;
            $this->woo_image = null;
            $this->woo_attributes = null;
            $this->woo_last_update = null;
        };
    }

    public function delete(): Closure
    {
        return function () {};
    }

    public function deleteBefore(): Closure
    {
        return function () {};
    }

    public function save(): Closure
    {
        return function () {
            // Handle WooCommerce integer fields before saving
            //$this->woo_variation_id = $this->idvariante;
            if ($this->woo_stock_quantity === '') {
                $this->woo_stock_quantity = null;
            }

            return true; // Continue with original save()
        };
    }

    public function saveBefore(): Closure
    {
        return function () {

            // tu código aquí
            // saveBefore() se ejecuta antes de hacer el save() del modelo.
            // Si devolvemos false, impedimos el save().
        };
    }

    public function saveInsert(): Closure
    {
        return function () {};
    }

    public function saveInsertBefore(): Closure
    {
        return function () {
            // tu código aquí
            // saveInsertBefore() se ejecuta antes de hacer el saveInsert() del modelo.
            // Si devolvemos false, impedimos el saveInsert().
        };
    }

    public function saveUpdate(): Closure
    {
        return function () {
            // tu código aquí
            // saveUpdate() se ejecuta una vez realizado el saveUpdate() del modelo,
            // cuando ya se ha guardado el registro en la base de datos
        };
    }

    public function saveUpdateBefore(): Closure
    {
        return function () {
            // tu código aquí
            // saveUpdateBefore() se ejecuta antes de hacer el saveUpdate() del modelo.
            // Si devolvemos false, impedimos el saveUpdate().
        };
    }

    public function test(): Closure
    {
        return function () {
            // Handle WooCommerce fields
            $this->woo_sku = Tools::noHtml($this->woo_sku ?? '');
            $this->woo_image = Tools::noHtml($this->woo_image ?? '');

            // Convert empty strings to null for integer fields
            if ($this->woo_variation_id === '') {
                $this->woo_variation_id = null;
            }

            // Set woo_variation_id if empty (this runs before save)
            // if (empty($this->woo_variation_id) && !empty($this->idvariante)) {
            //     $this->woo_variation_id = $this->idvariante;
            //     error_log("Set woo_variation_id in test(): " . $this->woo_variation_id);
            // }

            if ($this->woo_stock_quantity === '') {
                $this->woo_stock_quantity = null;
            }

            // Validate WooCommerce SKU length
            if (!empty($this->woo_sku) && strlen($this->woo_sku) > 30) {
                Tools::log()->warning(
                    'invalid-column-length',
                    ['%value%' => $this->woo_sku, '%column%' => 'woo_sku', '%min%' => '1', '%max%' => '30']
                );
                return false;
            }

            return true; // Continue with original test()
        };
    }

    public function testBefore(): Closure
    {
        return function () {
            // tu código aquí
            // test se ejecuta justo antes del método test del modelo.
            // Si devolvemos false, impedimos el save() y el resto de test().
        };
    }
}
