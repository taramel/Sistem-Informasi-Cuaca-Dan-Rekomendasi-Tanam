		</main>
	</div>
</div>

<script>window.SICUAT_BASE_URL = '<?= base_url() ?>';</script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?php if (isset($extra_js)) : ?>
	<?= $extra_js ?>
<?php endif; ?>
</body>
</html>
