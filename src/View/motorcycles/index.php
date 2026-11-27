<div class="ui segment">
    <h2 class="ui header">
        <i class="motorcycle icon"></i>
        <div class="content">
            Motorcycles
            <div class="sub header">The whole fleet with daily rates.</div>
        </div>
    </h2>

    <table class="ui celled table">
        <thead>
            <tr>
                <th>Registration No</th>
                <th>Make</th>
                <th>Model</th>
                <th>Daily Rate</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['motorcycles'] as $motorcycle) { ?>
                <tr>
                    <td><?= htmlspecialchars($motorcycle->regNo) ?></td>
                    <td><?= htmlspecialchars($motorcycle->make) ?></td>
                    <td><?= htmlspecialchars($motorcycle->model) ?></td>
                    <td>€<?= htmlspecialchars($motorcycle->rate) ?></td>
                    <td>
                        <?php if ($motorcycle->isActive()): ?>
                            <div class="ui green label">Available</div>
                        <?php else: ?>
                            <div class="ui grey label">Not available</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="/MotorcycleRentalSystem/public/motorcycles/<?= htmlspecialchars(urlencode($motorcycle->regNo)) ?>" class="ui small blue button">
                            <i class="info circle icon"></i> Details
                        </a>
                        <?php if ($motorcycle->isActive()): ?>
                            <a href="/MotorcycleRentalSystem/public/reservations/new?motorcycle=<?= htmlspecialchars(urlencode($motorcycle->regNo)) ?>" class="ui small green button">
                                <i class="calendar plus icon"></i> Book
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
