<?php

namespace Blesta\Core\Util\Common\Classes;

use \Model as BaseModel;

/**
 * Base class for models
 *
 * @package blesta
 * @subpackage blesta.core.Util.Common.Classes
 * @copyright Copyright (c) 2023, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */
#[\AllowDynamicProperties]
class Model extends BaseModel
{
    protected $models;
    protected $components;
    protected $helpers;

    public function __construct($db_info = null)
    {
        parent::__construct($db_info);

        $this->models = new \stdClass();
        $this->components = new \stdClass();
        $this->helpers = new \stdClass();
    }
}
