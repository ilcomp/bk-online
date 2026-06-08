<?php
$author_id = $args['author_id'] ?? false;

$total_predictions = (int) get_field('predictions_count', 'user_' . $author_id);
$wins              = (int) get_field('wins_count', 'user_' . $author_id);
$refunds           = (int) get_field('refunds_count', 'user_' . $author_id);
$losses            = (int) get_field('losses_count', 'user_' . $author_id);
$profit            = get_field('total_profit', 'user_' . $author_id) ?: 0;
?>

<section class="section-author-statistica section-page">
    <h2 class="section__caption">Статистика</h2>
    
    <ul class="section-author-statistica-totals">
        <li class="section-author-statistica-item">
            <span class="section-author-statistica-circle" style="--target-progress: <?php echo $total_predictions ? 100 : 0; ?>%;--target-color: #000000;">
                <?php echo $total_predictions; ?>
            </span>
            Прогнозов
        </li>

        <li class="section-author-statistica-item">
            <span class="section-author-statistica-circle" style="--target-progress: <?php echo $total_predictions ? round($wins / $total_predictions * 100) : 0; ?>%;--target-color: #00C659">
                <?php echo $wins; ?>
            </span>
            Выигрышей
        </li>

        <li class="section-author-statistica-item">
            <span class="section-author-statistica-circle" style="--target-progress: <?php echo $total_predictions ? round($refunds / $total_predictions * 100) : 0; ?>%;--target-color: #FFA500;">
                <?php echo $refunds; ?>
            </span>
            Возвратов
        </li>

        <li class="section-author-statistica-item">
            <span class="section-author-statistica-circle" style="--target-progress: <?php echo $total_predictions ? round($losses / $total_predictions * 100) : 0; ?>%;--target-color: #EB4242;">
                <?php echo $losses; ?>
            </span>
            Проигрышей
        </li>
    </ul>

    <p class="section-author-statistica-total">
        Прибыль <span><?php echo number_format($profit, 0, '', ' '); ?> ₽</span>
    </p>
</section>
