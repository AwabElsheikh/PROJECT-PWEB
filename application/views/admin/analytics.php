<style>
.analytics-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    transition: transform 0.3s ease;
}

.analytics-card:hover {
    transform: translateY(-5px);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: white;
    margin-bottom: 15px;
}

.stat-icon.revenue {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.stat-icon.transactions {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.stat-icon.today {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.stat-value {
    font-size: 32px;
    font-weight: 700;
    color: #333;
    margin: 10px 0;
}

.stat-label {
    color: #999;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.top-items-table {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.top-items-table table {
    margin-bottom: 0;
}

.top-items-table th {
    border-top: none;
    color: #667eea;
    font-weight: 600;
}

.rank-badge {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: white;
}

.rank-1 { background: linear-gradient(135deg, #FFD700, #FFA500); }
.rank-2 { background: linear-gradient(135deg, #C0C0C0, #808080); }
.rank-3 { background: linear-gradient(135deg, #CD7F32, #8B4513); }
.rank-other { background: linear-gradient(135deg, #667eea, #764ba2); }
</style>

<div class="app-title">
    <div>
        <h1><i class="fa fa-chart-line"></i> Sales Analytics</h1>
        <p>Track your cafe's performance and insights</p>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="analytics-card">
            <div class="stat-icon revenue">
                <i class="fa fa-dollar-sign"></i>
            </div>
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value">Rp <?= number_format($total_revenue, 0, ',', '.') ?></div>
            <p class="text-muted mb-0"><small>All time earnings</small></p>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="analytics-card">
            <div class="stat-icon transactions">
                <i class="fa fa-receipt"></i>
            </div>
            <div class="stat-label">Total Transactions</div>
            <div class="stat-value"><?= $transaction_count ?></div>
            <p class="text-muted mb-0"><small>Completed orders</small></p>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="analytics-card">
            <div class="stat-icon today">
                <i class="fa fa-calendar-day"></i>
            </div>
            <div class="stat-label">Today's Revenue</div>
            <div class="stat-value">Rp <?= number_format($today_revenue, 0, ',', '.') ?></div>
            <p class="text-muted mb-0"><small><?= $today_count ?> transactions today</small></p>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="top-items-table">
            <h3 style="color: #667eea; margin-bottom: 20px;"><i class="fa fa-trophy"></i> Top Selling Items</h3>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="60">Rank</th>
                        <th>Menu Item</th>
                        <th class="text-center">Quantity Sold</th>
                        <th class="text-right">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($top_items) > 0): ?>
                        <?php $rank = 1; foreach($top_items as $item): ?>
                        <tr>
                            <td>
                                <span class="rank-badge rank-<?= $rank <= 3 ? $rank : 'other' ?>">
                                    <?= $rank ?>
                                </span>
                            </td>
                            <td><strong><?= $item->nama_menu_d ?></strong></td>
                            <td class="text-center">
                                <span class="badge badge-primary"><?= $item->total_sold ?> items</span>
                            </td>
                            <td class="text-right">
                                <strong>Rp <?= number_format($item->total_revenue, 0, ',', '.') ?></strong>
                            </td>
                        </tr>
                        <?php $rank++; endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No transaction data available yet
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="tile">
            <h3 class="tile-title"><i class="fa fa-lightbulb"></i> Business Insights</h3>
            <div class="tile-body">
                <div class="alert alert-success">
                    <i class="fa fa-check-circle"></i> <strong>Great job!</strong> You have processed <strong><?= $transaction_count ?></strong> transactions with total revenue of <strong>Rp <?= number_format($total_revenue, 0, ',', '.') ?></strong>
                </div>
                <?php if($today_count > 0): ?>
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> Today you've made <strong>Rp <?= number_format($today_revenue, 0, ',', '.') ?></strong> from <strong><?= $today_count ?></strong> transactions.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
