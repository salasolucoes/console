<?php

declare(strict_types=1);

namespace Sala\Console\Console\Commands;

use Sala\Console\Concerns\InteractsWithPhinx;
use Sala\Console\Console\PhinxRunner;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'migrate:reset',
    description: 'Reverte todas as migrações (equivalente a rollback -t 0)',
)]
class MigrateReset extends Command
{
    use InteractsWithPhinx;

    public function __construct(
        private PhinxRunner $phinx,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->configureCommonPhinxOptions($this);
        $this->configureRollbackOptions($this);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $options = $this->phinxOptions($input);

        // Reset = rollback até à versão 0, ignorando breakpoints.
        $options[] = '--target=0';
        $options[] = '--force';

        $this->phinx->run('rollback', null, $options);

        return Command::SUCCESS;
    }
}
