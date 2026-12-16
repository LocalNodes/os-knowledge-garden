# Launch gate: a resume mode for a restore stopped part-way

**From:** the 22.2 lane's backup fix round, 2026-11-11.

Today a restore that fails after it has started deleting tells the operator to keep the pause and finish by hand. Before a real community depends on restores, `restore-site.sh` should be able to pick up from the step that failed, with a test for each step.

Not pilot scope: pilots restore with us at the keyboard.
