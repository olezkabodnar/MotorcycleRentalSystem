<?php $motorcycle = $data['motorcycle']; ?>
<div class="ui segment">
    <h2 class="ui header">
        <i class="motorcycle icon"></i>
        <div class="content">
            <?= htmlspecialchars($motorcycle->name()) ?>
            <div class="sub header"><?= htmlspecialchars($motorcycle->regNo) ?></div>
        </div>
    </h2>

    <table class="ui definition table">
        <tbody>
            <tr>
                <td class="four wide">Make</td>
                <td><?= htmlspecialchars($motorcycle->make) ?></td>
            </tr>
            <tr>
                <td>Model</td>
                <td><?= htmlspecialchars($motorcycle->model) ?></td>
            </tr>
            <tr>
                <td>Daily rate</td>
                <td>€<?= htmlspecialchars($motorcycle->rate) ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>
                    <?php if ($motorcycle->isActive()): ?>
                        <div class="ui green label">Available</div>
                    <?php else: ?>
                        <div class="ui grey label">Not available</div>
                    <?php endif; ?>
                </td>
            </tr>
        </tbody>
    </table>

    <h3 class="ui header">Reservation history</h3>
    <?php if (count($data['history']) == 0): ?>
        <p>No reservations for this motorcycle yet.</p>
    <?php else: ?>
        <table class="ui celled table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['history'] as $reservation) { ?>
                    <tr>
                        <td>
                            <a href="/MotorcycleRentalSystem/public/reservations/<?= htmlspecialchars($reservation->id) ?>">
                                #<?= htmlspecialchars($reservation->id) ?>
                            </a>
                        </td>
                        <td>
                            <?php if ($reservation->customerName == ''): ?>
                                <span class="ui grey text">Unknown customer</span>
                            <?php else: ?>
                                <?= htmlspecialchars($reservation->customerName) ?>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($reservation->startDate) ?></td>
                        <td><?= htmlspecialchars($reservation->endDate) ?></td>
                        <td>€<?= htmlspecialchars(number_format($reservation->price, 2)) ?></td>
                        <td>
                            <?php if ($reservation->isActive()): ?>
                                <div class="ui green label">Active</div>
                            <?php else: ?>
                                <div class="ui grey label">Cancelled</div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="ui divider"></div>
    <?php if ($motorcycle->isActive()): ?>
        <a href="/MotorcycleRentalSystem/public/reservations/new?motorcycle=<?= htmlspecialchars(urlencode($motorcycle->regNo)) ?>" class="ui green button">
            <i class="calendar plus icon"></i> Book this motorcycle
        </a>
    <?php endif; ?>
    <a href="/MotorcycleRentalSystem/public/motorcycles" class="ui button">Back to motorcycles</a>
</div>
