<?php
\\OCP\\Util::addStyle('vapor', 'nova');
\\OCP\\Util::addScript('vapor', 'nova');
$novaCounters = $_['counter'] ?? [];
?>
<div id="app-content">
    <div id="app-content-wrapper">
        <div class="vapor-body-wrapper" id="vapor-body-wrapper">
            <header class="nova-page-heading">
                <div><span class="nova-eyebrow">YOUR PERSONAL DOWNLOAD CLOUD</span><h1>Dashboard</h1><p>Manage your downloads, torrents and media in one place.</p></div>
                <span class="nova-status-pill"><i></i> Workspace ready</span>
            </header>
            <section class="nova-stats" aria-label="Download overview">
                <article class="nova-stat-card nova-stat-active">
                    <span class="nova-stat-icon" aria-hidden="true">↗</span>
                    <div><span class="nova-stat-label">Active downloads</span><strong id="nova-stat-active"><?php p((int)($novaCounters['active'] ?? 0)); ?></strong></div>
                </article>
                <article class="nova-stat-card">
                    <span class="nova-stat-icon" aria-hidden="true">◷</span>
                    <div><span class="nova-stat-label">In queue</span><strong id="nova-stat-waiting"><?php p((int)($novaCounters['waiting'] ?? 0)); ?></strong></div>
                </article>
                <article class="nova-stat-card">
                    <span class="nova-stat-icon" aria-hidden="true">✓</span>
                    <div><span class="nova-stat-label">Completed</span><strong id="nova-stat-complete"><?php p((int)($novaCounters['complete'] ?? 0)); ?></strong></div>
                </article>
                <article class="nova-stat-card">
                    <span class="nova-stat-icon" aria-hidden="true">!</span>
                    <div><span class="nova-stat-label">Failed</span><strong id="nova-stat-fail"><?php p((int)($novaCounters['fail'] ?? 0)); ?></strong></div>
                </article>
                <article class="nova-stat-card">
                    <span class="nova-stat-icon" aria-hidden="true">▶</span>
                    <div><span class="nova-stat-label">Video tasks</span><strong id="nova-stat-ytdl"><?php p((int)($novaCounters['ytdl'] ?? 0)); ?></strong></div>
                </article>
            </section>
            <div id="vapor-form-wrapper" class="vapor-form-wrapper"></div>
            <div id="vapor-table-wrapper" class="table" type="active-downloads"></div>
        </div>
    </div>
</div>
