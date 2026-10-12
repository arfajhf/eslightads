<?php
/**
 * TigerROI Protected Module (AES-256)
 * Copyright (c) TigerROI
 */
if (!defined('ABSPATH') && !defined('WPINC')) { exit; }
if (!class_exists('TigerROI_Security_Core', false)) {
    $secPath = dirname(__DIR__, 2) . '/includes/core/class-tigerroi-sec-core.php';
    if (!file_exists($secPath)) {
        $secPath = dirname(__DIR__) . '/class-tigerroi-sec-core.php';
    }
    if (!file_exists($secPath)) {
        $secPath = defined('TIGERROI_PLUGIN_DIR') ? TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-sec-core.php' : __DIR__ . '/class-tigerroi-sec-core.php';
    }
    if (file_exists($secPath)) {
        require_once $secPath;
    }
}
eval('?>' . TigerROI_Security_Core::decrypt('IaGT7aDvLtNGYs6kq9xIUQWKunxccNeBaK1CGlJ2J2ChP7pu5Jz44Z/oPcIj9firMYqoiWj2R0iCbKOqFLDC/aMgEg/inyxYlwtOpJJDSE2kK3X3Cto54EtmnRvklfEXYJJLFxxpdwEWgvrpSe+cLmZ2GATJTARJvEKyMxiVYP59Gqc8w33ufvgLiQ6NTcarvqkLJhbUD2yFPU86mCnyrrP9mBINNnuwGqtTNVaEH+Op3NIhF1D4LG5Rl+ozA9oAWpoOvV3PWIIKtf/rqHcDTHPCyiIkZRQEzTKF+5e4IUw+vHqlXteEgNYwoOx2AQ/fJjMHT8qUYcCkcU+Ps8ngLeHo0Gv3FAW9W8O6BXgbuo2MKIhptj8vbS05JVpEMYz3ukR/h7FuqovYihkmctnNv9VsI2LLNzYodBm4iogsKFOzVz9zrv43qWDIbKNuZZp+6Vm54cWTX37KgeEIV4AcVqfK6Cll3t1X7t01Jh1BIBt+PS1y/RYPJRInCbWjyKVmIMQoJNt/j0QNTkb+VYAmmrH92cL8UGyWbExSx0MZS7LVT2IFBLuqQ/vXSnT/uWv75SQq8vFwaXdew55KHKyA9jOpfSNSnmfAtVPWs701qkSh0EArXi+aST/LL3LoUTXKCNGwtHf4dYHbG+oWSzoNKLXY4XZbDZJ/n6NcgSkycwkz5dz9leJYz/K7ARnhglKyOOknJozHJV23OOHJ/HV4abDyCvC+RS934qyv+xNDJZsxGTv8fvj0mnKls54IyAly4W2xifS9azC7TIsUOkxfWAoKxXQU36z/Y30ww1ANx0Eo+wZtSI6EWQaYZA/DHMzPaTf55acCCVLh3SX61mGa4in4pm/PCB2DLWr73MM4YkJD2FS5tuVy8FJpo18UQ8LlaMSTn7KLOoBzoud+jefuhOgPq4MmGbyBOqNsI0noDMqVfLFwfnsV9LWmQ70LLEfoObZwe/P93d4BZopCB1HzlcsPq9vzZjxur1x3ZEVfILyelsV85woWRCTOB1TH1cwxSfXGTFKNMeueZKdoEdhpO5NEMF1yU6FPX+DL0U/MrgND0BHcOX9qyxSRWVluVvfao56NNYJxK9XkiKke4VlHrtJqVGwISTbsY2fii2+1zBmHsZQKUZcyyMF2nMFrXA/eNgbdgVLL2gMzRNkl5GG3VOL9k4F58rCAPBonTjl2UG2SOO0CQMyKZ9r7UE9wcTveSONTAcr71NZDUQHmYlZMxz/W8xq92obnHEykdjIpKUPBHkrSmZ4DHAe6tdkNffTXc5PqycsK90U6Ngke2Pdmpm6QMlnNyWbvhbiaUSAa92pYzgYtWAx1IjvyDOPjWZL0'));
