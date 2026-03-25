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

        .icon-blue {
            background-color: #EFF6FF;
            color: #1D4ED8;
        }

        .icon-indigo {
            background-color: #EEF2FF;
            color: #4338CA;
        }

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
            font-size: 0.75rem;
            color: #9CA3AF;
            margin-top: 4px;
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
            position: relative;
            overflow: hidden;
        }

        .branding-card::after {
            content: '';
            position: absolute;
            right: -20px;
            top: -20px;
            width: 100px;
            height: 100px;
            background: rgba(26, 86, 219, 0.03);
            border-radius: 50%;
        }

        .branding-logo {
            height: 70px;
            width: auto;
            margin-right: 24px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.05));
        }

        .branding-text h3 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1A56DB;
            margin-bottom: 4px;
            letter-spacing: -0.01em;
        }

        .branding-text p {
            font-size: 0.95rem;
            color: #4B5563;
            margin: 0;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .branding-card {
                padding: 20px;
                flex-direction: column;
                text-align: center;
            }
            .branding-logo {
                margin-right: 0;
                margin-bottom: 16px;
                height: 60px;
            }
        }
    </style>
<?php $this->endSection(); ?>

<?php $this->section('content'); ?>
<div class="dashboard-container">
    <div class="row">
        <!-- Card Siswa Aktif -->
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="stat-card">
                <div class="stat-icon-wrapper icon-blue">
                    <i class="fas fa-user-graduate fa-lg"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Siswa Aktif</div>
                    <div class="stat-value"><?= esc($usercount['count_active']) ?></div>
                    <div class="stat-subtext">dari total <b><?= esc($usercount['count_all']) ?></b> siswa</div>
                </div>
            </div>
        </div>

        <!-- Card Total Kelas -->
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="stat-card">
                <div class="stat-icon-wrapper icon-indigo">
                    <i class="fas fa-th-list fa-lg"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Total Kelas</div>
                    <div class="stat-value"><?= esc($categorycount['total']) ?></div>
                    <div class="stat-subtext">Kelas terdaftar</div>
                </div>
            </div>
        </div>

        <!-- Branding Card -->
        <div class="col-lg-6 col-12 mb-4">
            <div class="branding-card">
                <img src="<?= base_url() ?>images/logo-smkn6.png" class="branding-logo" alt="Logo SMKN 6 Surakarta">
                <div class="branding-text">
                    <h3>SMK Negeri 6 Surakarta</h3>
                    <p>Sistem Manajemen Kehadiran Digital</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->endSection(); ?>
