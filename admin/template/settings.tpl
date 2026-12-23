import(common.tpl)
#pd-host|value = <?php echo htmlspecialchars($this->pd['host'] ?? 'admin.plandalf.dev', ENT_QUOTES); ?>
#pd-test|addNewAttribute = <?php if (($this->pd['mode'] ?? '') === 'test') echo 'selected'; ?>
#pd-always|addNewAttribute = <?php if (!empty($this->pd['always'])) echo 'checked'; ?>
