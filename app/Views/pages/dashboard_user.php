<?php $this->extend('layout/main_layout'); ?>

<?php $this->section('css'); ?>
    <style>
        .dashboard-container {
            padding-top: 10px;
        }
        
        /* Stats Card Styling */
        .stat-card {
            background-color: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            padding: 24px;
            height: 100%;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            position: relative;
        }
        
        .stat-card:hover {
            border-color: #D1D5DB;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
        }

        .stat-icon-wrapper {
            width: 56px;
            height: 56px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            flex-shrink: 0;
        }

        .icon-blue { background-color: #EFF6FF; color: #1D4ED8; }
        .icon-green { background-color: #F0FDF4; color: #166534; }

        .stat-content {
            flex: 1;
        }

        .stat-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: #6B7280;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .stat-value {
            font-size: 1.875rem;
            font-weight: 700;
            color: #111827;
            line-height: 1.2;
        }

        .stat-subtext {
            font-size: 0.8rem;
            color: #4B5563;
            margin-top: 4px;
        }

        .link-detail {
            position: absolute;
            top: 24px;
            right: 24px;
            color: #9CA3AF;
            transition: color 0.2s;
        }
        
        .link-detail:hover {
            color: #1D4ED8;
        }

        /* Branding Card Styling */
        .branding-card {
            background: linear-gradient(to right, #ffffff, #f8faff);
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            padding: 24px 32px;
            height: 100%;
            display: flex;
            align-items: center;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .branding-logo {
            height: 70px;
            width: auto;
            margin-right: 24px;
        }

        .branding-text h3 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1A56DB;
            margin-bottom: 4px;
        }

        .branding-text p {
            font-size: 0.95rem;
            color: #4B5563;
            margin: 0;
            font-weight: 500;
        }
    </style>
<?php $this->endSection(); ?>

<?php $this->section('content'); ?>
<div class="dashboard-container">
    <div class="row">
        <!-- User Welcome -->
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-label">Selamat Datang</div>
                    <div class="stat-value" style="font-size: 1.4rem; padding-top: 5px;"><?= esc($user['name']) ?></div>
                    <div class="stat-subtext"><?= esc($user['category_name']) ?></div>
                </div>
            </div>
        </div>

        <!-- Attendance Stats -->
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="stat-card">
                <a href="<?=base_url('attendance')?>" class="link-detail" title="Lihat detail">
                    <i class="fas fa-external-link-alt"></i>
                </a>
                <div class="stat-icon-wrapper icon-green">
                    <i class="fas fa-calendar-check fa-lg"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Kehadiran</div>
                    <div class="stat-value">
                        <?php if($attendancecount) { echo esc($attendancecount['hadir_count']); } else { echo "0";}?>
                    </div>
                    <div class="stat-subtext">Ijin: <b><?php if($attendancecount) { echo esc($attendancecount['ijin_count']); } else { echo "0";}?></b> hari</div>
                </div>
            </div>
        </div>

        <!-- Branding Card -->
        <div class="col-lg-6 col-12 mb-4">
            <div class="branding-card">
                <img src="<?= base_url() ?>images/logo-smkn6.png" class="branding-logo" alt="Logo">
                <div class="branding-text">
                    <h3>SMK Negeri 6 Surakarta</h3>
                    <p>Sistem Manajemen Kehadiran Digital</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->endSection(); ?>
