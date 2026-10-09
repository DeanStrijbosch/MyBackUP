<main class="page-content">
	<section class="calculator" aria-labelledby="calculator-title">
		<p class="eyebrow">PHP Backend - Week 9</p>
		<h1 id="calculator-title">Calculator</h1>

		<form class="calculator-form" method="post" action="index.php">
			<div class="calculator-fields">
				<div class="form-field">
					<label for="first-number">First number</label>
					<input id="first-number" name="first_number" type="number" step="any" value="<?= escapeHtml($firstNumber) ?>" required>
				</div>
				<div class="form-field">
					<label for="second-number">Second number</label>
					<input id="second-number" name="second_number" type="number" step="any" value="<?= escapeHtml($secondNumber) ?>" required>
				</div>
				<div class="form-field">
					<label for="operation">Operation</label>
					<select id="operation" name="operation">
						<?php foreach ($operations as $operationValue => $definition): ?>
							<option value="<?= escapeHtml($operationValue) ?>" <?= $operation === $operationValue ? 'selected' : '' ?>><?= escapeHtml($definition['label']) ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="form-actions">
				<button class="calculate-button" type="submit">Calculate</button>
				<button class="reset-button" type="submit" name="reset" value="1" formnovalidate>Reset</button>
			</div>
		</form>

		<?php if ($errorMessage !== ''): ?>
			<p class="calculation-message" role="alert"><?= escapeHtml($errorMessage) ?></p>
		<?php elseif ($result !== null): ?>
			<p class="calculation-result" aria-live="polite"><?= escapeHtml($resultSentence) ?> <output><?= escapeHtml($result) ?></output>.</p>
		<?php endif; ?>
	</section>
</main>