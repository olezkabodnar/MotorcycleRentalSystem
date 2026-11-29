<?php $reservation = $data['reservation']; ?>
<div class="ui segment">
    <h2 class="ui header">
        <i class="calendar alternate icon"></i>
        <div class="content">
            Reservation #<?= htmlspecialchars($reservation->id) ?>
            <div class="sub header">
                <?php if ($reservation->isActive()): ?>
                    <div class="ui green label">Active</div>
                <?php else: ?>
                    <div class="ui grey label">Cancelled</div>
                <?php endif; ?>
            </div>
        </div>
    </h2>

    <?php if ($data['error']): ?>
        <div class="ui negative message">
            <div class="header">Error</div>
            <p><?= htmlspecialchars($data['error']) ?></p>
        </div>
    <?php endif; ?>

    <table class="ui definition table">
        <tbody>
            <tr>
                <td class="four wide">Customer</td>
                <td>
                    <?php if ($reservation->customerName == ''): ?>
                        <span class="ui grey text">Unknown customer</span>
                    <?php else: ?>
                        <?= htmlspecialchars($reservation->customerName) ?>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td>Motorcycle</td>
                <td>
                    <a href="/MotorcycleRentalSystem/public/motorcycles/<?= htmlspecialchars(urlencode($reservation->regNo)) ?>">
                        <?= htmlspecialchars($reservation->motorcycleName . ' (' . $reservation->regNo . ')') ?>
                    </a>
                </td>
            </tr>
            <tr>
                <td>Start date</td>
                <td><?= htmlspecialchars($reservation->startDate) ?></td>
            </tr>
            <tr>
                <td>End date (return day)</td>
                <td><?= htmlspecialchars($reservation->endDate) ?></td>
            </tr>
            <tr>
                <td>Total price</td>
                <td>€<?= htmlspecialchars(number_format($reservation->price, 2)) ?></td>
            </tr>
        </tbody>
    </table>

    <h3 class="ui header">Extras</h3>
    <?php if (count($data['extras']) == 0): ?>
        <p>No extras.</p>
    <?php else: ?>
        <table class="ui celled table">
            <thead>
                <tr>
                    <th>Extra</th>
                    <th>Charged</th>
                    <th>Price when booked</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['extras'] as $extra) { ?>
                    <tr>
                        <td><?= htmlspecialchars($extra['Name']) ?></td>
                        <td><?= $extra['ChargeType'] == 'per_day' ? 'per day' : 'once' ?></td>
                        <td>€<?= htmlspecialchars($extra['Price']) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="ui divider"></div>

    <?php if ($reservation->isActive()): ?>
        <form method="post" action="/MotorcycleRentalSystem/public/reservations/<?= htmlspecialchars($reservation->id) ?>"
              style="display: inline;" onsubmit="return confirm('Cancel this reservation?');">
            <input type="hidden" name="_method" value="DELETE">
            <button class="ui red button" type="submit">
                <i class="ban icon"></i> Cancel Reservation
            </button>
        </form>
    <?php endif; ?>
    <a href="/MotorcycleRentalSystem/public/reservations" class="ui button">Back to bookings</a>
</div>
