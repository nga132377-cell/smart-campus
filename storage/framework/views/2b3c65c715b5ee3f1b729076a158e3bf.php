<?php $__env->startSection('title', 'Pemesanan Ruang'); ?>

<?php $__env->startSection('content'); ?>
<div class="filters" id="booking-filters">
    <div class="field">
        <label for="category">Kategori</label>
        <select id="category" name="category">
            <option value="">Semua</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($c->id); ?>" <?php echo e((string)$category === (string)$c->id ? 'selected' : ''); ?>><?php echo e($c->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="field">
        <label for="date">Tanggal</label>
        <input type="date" id="date" name="date" value="<?php echo e($date); ?>" min="<?php echo e(\Carbon\Carbon::today()->toDateString()); ?>"
               max="<?php echo e(\Carbon\Carbon::today()->addDays((int) config('campus.booking.max_days_ahead',30))->toDateString()); ?>">
    </div>
    <div class="field">
        <label for="capacity">Kapasitas min.</label>
        <input type="number" id="capacity" name="capacity" value="<?php echo e($capacity); ?>" min="0" placeholder="0">
    </div>
    <button class="btn secondary" type="button" id="apply-filters">Terapkan</button>
    <a class="btn secondary" href="<?php echo e(route('pemesanan.riwayat')); ?>">Riwayat</a>
</div>
<p class="muted" id="availability-status" aria-live="polite"></p>

<div class="table-wrap">
    <table class="data" id="availability-table">
        <caption>Ruang (kapasitas) dan ketersediaan per sesi. Sel <strong>Terisi</strong> tidak dapat dipilih.</caption>
        <thead>
            <tr>
                <th>Ruang (kapasitas)</th>
                <?php $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th><?php echo e($s->name); ?><br><small class="muted"><?php echo e($s->timeRange()); ?></small></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
        </thead>
        <tbody id="availability-body">
            <?php $__empty_1 = true; $__currentLoopData = $facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($f->name); ?> (<?php echo e($f->capacity); ?>)<br><small class="muted"><?php echo e($f->category?->name); ?></small></td>
                    <?php $__currentLoopData = $f->availability; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td>
                            <button type="button" class="slot <?php echo e($slot['taken'] ? 'taken' : ''); ?> <?php echo e($slot['started'] ? 'started' : ''); ?>"
                                    data-facility="<?php echo e($f->id); ?>" data-session="<?php echo e($slot['session_id']); ?>"
                                    data-facility-name="<?php echo e($f->name); ?>" data-session-name="<?php echo e($slot['name']); ?>"
                                    <?php if(!$slot['available']): ?> disabled <?php endif; ?>>
                                <?php echo e($slot['taken'] ? 'Terisi' : ($slot['started'] ? 'Lewat' : 'Tersedia')); ?>

                            </button>
                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="<?php echo e(count($sessions)+1); ?>" class="muted">Tidak ada ruang.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="card" id="booking-form-card" style="margin-top:16px;max-width:560px">
    <h2>Ringkasan pemesanan</h2>
    <form method="POST" action="<?php echo e(route('pemesanan.store')); ?>" id="booking-form">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="facility_id" id="sel-facility">
        <input type="hidden" name="session_id" id="sel-session">
        <div class="field">
            <label>Ruang</label><div id="sel-facility-name" class="muted">—</div>
        </div>
        <div class="field">
            <label>Tanggal</label><div id="sel-date"><?php echo e($date); ?></div><input type="hidden" name="booking_date" id="sel-booking-date" value="<?php echo e($date); ?>">
        </div>
        <div class="field">
            <label>Sesi</label><div id="sel-session-name" class="muted">—</div>
        </div>
        <div class="field">
            <label for="purpose">Keperluan</label>
            <input type="text" id="purpose" name="purpose" maxlength="255" required placeholder="Praktikum jaringan kelas C">
        </div>
        <p class="muted" id="category-note"></p>
        <button class="btn block" type="submit" id="book-submit" disabled>Ajukan pemesanan</button>
        <p class="muted" id="book-status" aria-live="polite"></p>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/booking.js')); ?>" defer></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User.OWNER\Downloads\smart-campus-kel1-main\resources\views/bookings/index.blade.php ENDPATH**/ ?>