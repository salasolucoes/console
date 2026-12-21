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
    name: 'migrate:breakpoint',
    description: 'Gere breakpoints de migração',
    aliases: ['breakpoint'],
)]
class MigrateBreakpoint extends Command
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
        $this->configureBreakpointOptions($this);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->phinx->run('breakpoint', null, $this->phinxOptions($input));

        return Command::SUCCESS;
    }
}
