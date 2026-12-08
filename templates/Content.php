<?php
\OCP\Util::addStyle('vapor', 'nova');
?>
<div id="app-content">
    <!-- app-content-wrapper is optional, only use if app-content-list  -->
    <div id="app-content-wrapper">
        <div class="vapor-body-wrapper" id="vapor-body-wrapper">
            <header class="nova-page-heading">
                <div><span class="nova-eyebrow">YOUR PERSONAL DOWNLOAD CLOUD</span><h1>Dashboard</h1><p>Manage your downloads, torrents and media in one place.</p></div>
                <span class="nova-status-pill"><i></i> Workspace ready</span>
            </header>
            <div id="vapor-form-wrapper" class="vapor-form-wrapper"></div>
            <div id="vapor-table-wrapper" class="table" type="active-downloads"></div>
        </div>
    </div>
</div>
