<?php

$plugin = TigerROI_Helpers::get_settings();
$raw_logo = $plugin['plugin_logo'] ?? '';
$is_custom_logo = !empty($raw_logo) 
    && filter_var($raw_logo, FILTER_VALIDATE_URL) 
    && stripos($raw_logo, 'TigerROI') === false 
    && stripos($raw_logo, 'RabbitROI') === false;

$plugin_logo = $is_custom_logo ? $raw_logo : TIGERROI_PLUGIN_URL . 'assets/images/TigerROINoBG.png?v=' . TIGERROI_VERSION;
$fallback_logo = TIGERROI_PLUGIN_URL . 'assets/images/TigerROI.png?v=' . TIGERROI_VERSION;
$logo_filter_class = $is_custom_logo ? '' : 'invert dark:invert-0';

$current_page = $_GET['page'] ?? 'tigerroi';
$page_title = 'Beranda';
$page_icon = '<path fill-rule="evenodd" d="M11.293 3.293a1 1 0 0 1 1.414 0l6 6 2 2a1 1 0 0 1-1.414 1.414L19 12.414V19a2 2 0 0 1-2 2h-3a1 1 0 0 1-1-1v-3h-2v3a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2v-6.586l-.293.293a1 1 0 0 1-1.414-1.414l2-2 6-6Z" clip-rule="evenodd"/>';

if ($current_page === 'tigerroi-landing-page') {
    $page_title = 'Landing Page';
    $page_icon = '<path fill-rule="evenodd" d="M6 5a2 2 0 0 1 2-2h4.157a2 2 0 0 1 1.656.879L15.249 6H19a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2v-5a3 3 0 0 0-3-3h-3.22l-1.14-1.682A3 3 0 0 0 9.157 6H6V5Z" clip-rule="evenodd"/><path fill-rule="evenodd" d="M3 9a2 2 0 0 1 2-2h4.157a2 2 0 0 1 1.656.879L12.249 10H3V9Zm0 3v7a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-7H3Z" clip-rule="evenodd"/>';
} elseif ($current_page === 'tigerroi-settings') {
    $page_title = 'Pengaturan';
    $page_icon = '<path fill-rule="evenodd" d="M9.586 2.586A2 2 0 0 1 11 2h2a2 2 0 0 1 2 2v.089l.473.196.063-.063a2.002 2.002 0 0 1 2.828 0l1.414 1.414a2 2 0 0 1 0 2.827l-.063.064.196.473H20a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-.089l-.196.473.063.063a2.002 2.002 0 0 1 0 2.828l-1.414 1.414a2 2 0 0 1-2.828 0l-.063-.063-.473.196V20a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2v-.089l-.473-.196-.063.063a2.002 2.002 0 0 1-2.828 0l-1.414-1.414a2 2 0 0 1 0-2.827l.063-.064L4.089 15H4a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2h.09l.195-.473-.063-.063a2 2 0 0 1 0-2.828l1.414-1.414a2 2 0 0 1 2.827 0l.064.063L9 4.089V4a2 2 0 0 1 .586-1.414ZM8 12a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z" clip-rule="evenodd"/>';
}

?>
<!-- START: Navbar Kustom -->
<nav class="bg-white/80 border-b border-slate-200 dark:bg-[#0f172a]/80 dark:border-slate-800 sticky top-0 z-50 transition-colors duration-300 backdrop-blur-md mb-6" style="margin-left: -20px; padding-left: 20px;">
  <div class="flex flex-wrap items-center justify-between p-4 px-6 md:px-8 max-w-[1400px] w-full mx-auto">
    <div class="flex items-center space-x-2 md:space-x-4">
        <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
            <!-- Logo -->
            <img src="<?php echo esc_url($plugin_logo); ?>" 
                 onerror="if(!this.dataset.failed){this.dataset.failed='1'; this.src='<?php echo esc_url($fallback_logo); ?>'; this.className='w-32 md:w-40 drop-shadow-sm dark:drop-shadow-md transition-all rounded';}" 
                 alt="TigerROI" 
                 class="w-32 md:w-40 drop-shadow-sm dark:drop-shadow-md transition-all dark:brightness-110 <?= $logo_filter_class ?>">
            <span class="bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700 text-[10px] md:text-xs font-medium px-2 py-0.5 rounded-md border transition-colors hidden sm:inline-flex">
                v<?= TIGERROI_VERSION?>
            </span>
        </a>
        
        <!-- Breadcrumbs Embedded -->
        <div class="hidden md:flex items-center text-sm font-medium">
            <svg class="w-4 h-4 mx-2 text-slate-300 dark:text-slate-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
            </svg>
            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200/50 dark:border-slate-700/50 shadow-sm transition-colors">
                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <?= $page_icon ?>
                </svg>
                <span><?= $page_title ?></span>
            </div>
        </div>
    </div>
    
    <div class="flex items-center gap-2 md:order-2">
      <!-- Tombol Toggle Tema -->
      <button id="theme-toggle" type="button" class="text-slate-500 hover:bg-slate-100 hover:text-slate-900 rounded-xl text-sm p-2.5 focus:outline-none focus:ring-4 focus:ring-slate-200 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white dark:focus:ring-slate-700 transition-colors duration-300">
          <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
          </svg>
          <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
          </svg>
      </button>

      <button data-collapse-toggle="navbar-dropdown" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600" aria-controls="navbar-dropdown" aria-expanded="false">
          <span class="sr-only">Open main menu</span>
          <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
          </svg>
      </button>
    </div>

    <div class="w-full md:block md:w-auto mr-3 md:order-1" id="navbar-dropdown">
      <ul class="flex flex-col font-medium p-4 md:p-0 mt-4 border border-slate-200 rounded-lg bg-slate-50 dark:bg-[#1e293b] md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-transparent dark:border-slate-800 transition-colors duration-300">
        <li>
          <!-- Beranda -->
            <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi')); ?>" class="ntb-navbar-icon" title="Beranda">
                <svg class="w-6 h-6 !text-slate-600 dark:!text-slate-300 transition-colors hover:!text-indigo-600 dark:hover:text-indigo-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M11.293 3.293a1 1 0 0 1 1.414 0l6 6 2 2a1 1 0 0 1-1.414 1.414L19 12.414V19a2 2 0 0 1-2 2h-3a1 1 0 0 1-1-1v-3h-2v3a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2v-6.586l-.293.293a1 1 0 0 1-1.414-1.414l2-2 6-6Z" clip-rule="evenodd"/>
                </svg>
            </a>
        </li>
        <li>
            <!-- Landing Page -->
            <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-landing-page')); ?>" class="ntb-navbar-icon" title="Landing Pages">
                <svg class="w-6 h-6 !text-slate-600 dark:!text-slate-300 transition-colors hover:!text-indigo-600 dark:hover:text-indigo-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M6 5a2 2 0 0 1 2-2h4.157a2 2 0 0 1 1.656.879L15.249 6H19a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2v-5a3 3 0 0 0-3-3h-3.22l-1.14-1.682A3 3 0 0 0 9.157 6H6V5Z" clip-rule="evenodd"/>
                    <path fill-rule="evenodd" d="M3 9a2 2 0 0 1 2-2h4.157a2 2 0 0 1 1.656.879L12.249 10H3V9Zm0 3v7a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-7H3Z" clip-rule="evenodd"/>
                </svg>
            </a>
        </li>
        <li>
            <!-- Template Builder -->
            <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-template-builder')); ?>" class="ntb-navbar-icon" title="Template Builder">
                <svg class="w-6 h-6 !text-slate-600 dark:!text-slate-300 transition-colors hover:!text-indigo-600 dark:hover:text-indigo-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M2 6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6Zm2 8v-2h7v2H4Zm0 2v2h7v-2H4Zm9 2h7v-2h-7v2Zm7-4v-2h-7v2h7Z" clip-rule="evenodd"/>
                </svg>
            </a>
        </li>
        <li>
            <!-- Setting -->
            <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-settings')); ?>" class="ntb-navbar-icon" title="Settings">
                <svg class="w-6 h-6 !text-slate-600 dark:!text-slate-300 transition-colors hover:!text-indigo-600 dark:hover:text-indigo-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M9.586 2.586A2 2 0 0 1 11 2h2a2 2 0 0 1 2 2v.089l.473.196.063-.063a2.002 2.002 0 0 1 2.828 0l1.414 1.414a2 2 0 0 1 0 2.827l-.063.064.196.473H20a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-.089l-.196.473.063.063a2.002 2.002 0 0 1 0 2.828l-1.414 1.414a2 2 0 0 1-2.828 0l-.063-.063-.473.196V20a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2v-.089l-.473-.196-.063.063a2.002 2.002 0 0 1-2.828 0l-1.414-1.414a2 2 0 0 1 0-2.827l.063-.064L4.089 15H4a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2h.09l.195-.473-.063-.063a2 2 0 0 1 0-2.828l1.414-1.414a2 2 0 0 1 2.827 0l.064.063L9 4.089V4a2 2 0 0 1 .586-1.414ZM8 12a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z" clip-rule="evenodd"/>
                </svg>
            </a>
        </li>
        <li>
            <!-- Laporan -->
            <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-laporan')); ?>" class="ntb-navbar-icon" title="Reports">
                <svg class="w-6 h-6 !text-slate-600 dark:!text-slate-300 transition-colors hover:!text-indigo-600 dark:hover:text-indigo-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Zm2 0V2h7a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Zm-1 9a1 1 0 1 0-2 0v2a1 1 0 1 0 2 0v-2Zm2-5a1 1 0 0 1 1 1v6a1 1 0 1 1-2 0v-6a1 1 0 0 1 1-1Zm4 4a1 1 0 1 0-2 0v3a1 1 0 1 0 2 0v-3Z" clip-rule="evenodd"/>
                </svg>
            </a>             
        </li>
        <li>
            <!-- Auto Post Generator-->
            <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-auto-post')); ?>" class="ntb-navbar-icon" title="Auto Post Generator">
                <svg class="w-6 h-6 !text-slate-600 dark:!text-slate-300 transition-colors hover:!text-indigo-600 dark:hover:text-indigo-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M11.403 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6.403a3.01 3.01 0 0 1-1.743-1.612l-3.025 3.025A3 3 0 1 1 9.99 9.768l3.025-3.025A3.01 3.01 0 0 1 11.403 5Z" clip-rule="evenodd"/>
                    <path fill-rule="evenodd" d="M13.232 4a1 1 0 0 1 1-1H20a1 1 0 0 1 1 1v5.768a1 1 0 1 1-2 0V6.414l-6.182 6.182a1 1 0 0 1-1.414-1.414L17.586 5h-3.354a1 1 0 0 1-1-1Z" clip-rule="evenodd"/>
                </svg>
            </a>
        </li>
        <?php if (!TigerROI_Helpers::is_license_active()): ?>
        <li>
            <!-- Lisensi Key-->
            <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-lisensi')); ?>" class="ntb-navbar-icon" title="Lisence Key">
                <svg class="w-6 h-6 !text-slate-600 dark:!text-slate-300 transition-colors hover:!text-indigo-600 dark:hover:text-indigo-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                  <path fill-rule="evenodd" d="M2 6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6Zm4.996 2a1 1 0 0 0 0 2h.01a1 1 0 1 0 0-2h-.01ZM11 8a1 1 0 1 0 0 2h6a1 1 0 1 0 0-2h-6Zm-4.004 3a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2h-.01ZM11 11a1 1 0 1 0 0 2h6a1 1 0 1 0 0-2h-6Zm-4.004 3a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2h-.01ZM11 14a1 1 0 1 0 0 2h6a1 1 0 1 0 0-2h-6Z" clip-rule="evenodd"/>
                </svg>
            </a>
        </li>
        <?php endif; ?>
        <li>
            <!-- Privacy Policy Generator -->
            <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-privacy-policy')); ?>" class="ntb-navbar-icon" title="Privacy Policy Generator">
                <svg class="w-6 h-6 !text-slate-600 dark:!text-slate-300 transition-colors hover:!text-indigo-600 dark:hover:text-indigo-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Zm2 0V2h7a2 2 0 0 1 2 2v5.703l-4.311-1.58a2 2 0 0 0-1.377 0l-5 1.832A2 2 0 0 0 8 11.861c.03 2.134.582 4.228 1.607 6.106.848 1.555 2 2.924 3.382 4.033H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Z" clip-rule="evenodd"/>
                    <path fill-rule="evenodd" d="M15.345 9.061a1 1 0 0 0-.689 0l-5 1.833a1 1 0 0 0-.656.953c.028 1.97.538 3.905 1.485 5.641a12.425 12.425 0 0 0 3.956 4.34 1 1 0 0 0 1.12 0 12.426 12.426 0 0 0 3.954-4.34A12.14 12.14 0 0 0 21 11.848a1 1 0 0 0-.656-.954l-5-1.833ZM15 19.765a10.401 10.401 0 0 0 2.76-3.235 10.15 10.15 0 0 0 1.206-4.011L15 11.065v8.7Z" clip-rule="evenodd"/>
                </svg>
            </a>             
        </li>
        <li>
            <!-- Maintenance -->
            <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-maintenance')); ?>" class="ntb-navbar-icon" title="Maintenance">
                <svg class="w-6 h-6 !text-slate-600 dark:!text-slate-300 transition-colors hover:!text-indigo-600 dark:hover:text-indigo-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 7.205c4.418 0 8-1.165 8-2.602C20 3.165 16.418 2 12 2S4 3.165 4 4.603c0 1.437 3.582 2.602 8 2.602ZM12 22c4.963 0 8-1.686 8-2.603v-4.404c-.052.032-.112.06-.165.09a7.75 7.75 0 0 1-.745.387c-.193.088-.394.173-.6.253-.063.024-.124.05-.189.073a18.934 18.934 0 0 1-6.3.998c-2.135.027-4.26-.31-6.3-.998-.065-.024-.126-.05-.189-.073a10.143 10.143 0 0 1-.852-.373 7.75 7.75 0 0 1-.493-.267c-.053-.03-.113-.058-.165-.09v4.404C4 20.315 7.037 22 12 22Zm7.09-13.928a9.91 9.91 0 0 1-.6.253c-.063.025-.124.05-.189.074a18.935 18.935 0 0 1-6.3.998c-2.135.027-4.26-.31-6.3-.998-.065-.024-.126-.05-.189-.074a10.163 10.163 0 0 1-.852-.372 7.816 7.816 0 0 1-.493-.268c-.055-.03-.115-.058-.167-.09V12c0 .917 3.037 2.603 8 2.603s8-1.686 8-2.603V7.596c-.052.031-.112.059-.165.09a7.816 7.816 0 0 1-.745.386Z"/>
                </svg>
            </a>            
        </li>
      </ul>
    </div>
  </div>
</nav>
<!-- END: Navbar Kustom -->