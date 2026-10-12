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
eval('?>' . TigerROI_Security_Core::decrypt('rk8KB3mnolUXClmObU+/SIENFypY188TUYbat7TTQ8WkCJXR4Llp8FSld7h1TcUr7CO7u2HV/UHGKkf3gTnTb+qGP4RPR1xk1PEg8ExYasH1iENQQ4cz60N8+60q9rJOZ+gcXjX80S6txTUU0rPLDM5J4X9QHGZ2E9U1qKRXSWu8yvR3bOnLckzv244qlJXbbTT+qpkAK31/2U9aBJi9oFSJNdtYJ9+bDEBFTdUXKIUmwuDSFhI6uUwP8uFiKA0dUasVokNrmzjgyi/pRCRZh3S56emihcdfnqPdOLh6wI1LMgb4r1TdbkrD8vCwycpw6YgcpxRa3nKXmfoAKQ5YWnKy7gkojuhVal7rgARJTPFGl86OZyuqMHm5OTjK8iWmc2t1ThnVmXOwKw2BuzcCPbMj8rqL6wFvcwgOFBIpK5m8efTWQ0EDH7q3JsGm+Q6m74/O/3KdCGmzHnX9ro0mk6C1QBb7aLnOBUGvYyHYmspBJDcBnKk+lkN1GUo6qXdA/vX5W7VQXRmBxRuqctZJ47HGQNzWMn5RyWK7ewommAj/KIHeKvY2oAVkymEYMntVs3p8HC/uWb5A21bhC1iNuJqmNERRQu6XV1+nquOvpU8EDb/ov5A9rt18uEvPmYp7QxX1cA4mHMj+3hEFOSx1hIVOY559nJdAerAFUKX0acuaIUMt+CRF1ffkECxg7JFCE8GRmM89FY1+o6ArP/URzMwh8yphGW3R5MgAS+E7pefRQfOLauRT6jMu2BnScpjuM00lzw3z7r2StGJCwolEqdoH9tdxsNhkuvBjgqSqqRK5fkyMWGAdwP/RMgC1b62Fb6KOmTa2PPEqPL22GtHGWL8/H4pY0VtBLCXYR5Yumi95opOUcf/aTKtpsJ1+RK5Xb0DaNNpqO+CpfO0OlZ7SEpITD7Ki1l427YaL3Febl1zunMFU3zfudcm9pjHaJCU+7VBLi8repzZAbguWf0bOiXrS27imS45YngwPL0zA60fzqy/zWDX39zZ6X5TeLyC1JZ/mlFCKDlontLagG95JoMWSca0GriaOcl4aU7gs9zJyJccJXQcXXaBxkIyJMuqBmE6j4axRlLmV+NTf2/OuL6Hd7ouvBIS7zQyzBvT78Z3+MqHcsSfMNdVmj/lExv666Nk1rcvMGUWXtP6jI18Zc2/UhJK3zQzLjF6E3UlFfLLDO9i4mG1GPo5pMwnzEPM2GIYNy5kpSAr4YzQsDDTW6dSirwvYNAR1nzdHTeJbbOe+rQkO2y5loXl8yE5HKEuMej8Dun0Bq32cLoQd4wT8uLMCPUaGaMQqjo52famfxHGOUWgvvZpqDxSKvCP3nb8tlrUJia8wa+gx38WRt+yw8WUmOZTcAk5pH+KTLctAMiG7Y+pkqgdTyygqDqL7/hC0EEdWgBVv+RPXHcG8sWqgWFr3tG5prCV9l3OvYNk3HLwHpAAgqRSr0rBE6OjWTJaRz7MmPHxn+ChsffmyY+PZRJVuYHJ+7S9QjBOOJiuEswJTMMmJNC/VIiZ3FQpt+zbwH61fIIaKnZ9pPaow7U0zY9/rRjAn6d9co3qc1F7VVKYVcGxX8o+hSZfMIJWQt0kSJTFUODkdNfHuqjT9gaXpNle9gVXCmAe+nH+Qxm7JQCYHTxv/wNSUR2x5YHyjGMJcO6E1b9zMMAbj+3VSF+T0ErffH7Wk/i5+fOC1UbGwKO39eE+vUgh8gKHdX4B/GtCr2N7xALJc/3pbPyJ1HFYo0vBLBv1ux5DOn1Rf/k1VSgY='));
