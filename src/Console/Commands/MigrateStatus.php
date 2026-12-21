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
    name: 'migrate:status',
    description: 'Mostra o estado das migrações',
    aliases: ['status'],
)]
class MigrateStatus extends Command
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
        $this->configureStatusOptions($this);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->phinx->run('status', null, $this->phinxOptions($input));

        return Command::SUCCESS;
    }
}
