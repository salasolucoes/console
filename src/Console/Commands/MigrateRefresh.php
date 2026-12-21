<?php

declare(strict_types=1);

namespace Sala\Console\Console\Commands;

use Sala\Console\Concerns\InteractsWithPhinx;
use Sala\Console\Console\DatabaseManager;
use Sala\Console\Console\PhinxRunner;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\QuestionHelper;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ConfirmationQuestion;

#[AsCommand(
    name: 'migrate:refresh',
    description: 'Elimina todas as tabelas, executa as migrações e os seeders',
)]
class MigrateRefresh extends Command
{
    use InteractsWithPhinx;

    public function __construct(
        private DatabaseManager $db,
        private PhinxRunner $phinx,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->configureCommonPhinxOptions($this);
        $this->addOption('force', 'f', InputOption::VALUE_NONE, 'Não pedir confirmação');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $database = (string) ($_ENV['DB_DATABASE'] ?? '');
        $this->db->assertValidName($database);

        if (! $input->getOption('force')) {
            /** @var QuestionHelper $helper */
            $helper = $this->getHelper('question');
            $question = new ConfirmationQuestion(
                sprintf('Eliminar todas as tabelas de "%s"? [y/N] ', $database),
                false,
            );

            if (! $helper->ask($input, $output, $question)) {
                $output->writeln('<comment>Cancelado.</comment>');

                return Command::SUCCESS;
            }
        }

        try {
            $this->db->dropAllTables($database);
        } catch (\RuntimeException $e) {
            $output->writeln("<error>{$e->getMessage()}</error>");

            return Command::FAILURE;
        }

        $output->writeln('<info>Tabelas eliminadas. A executar migrações...</info>');
        $this->phinx->run('migrate', null, $this->phinxOptions($input));

        $output->writeln('<info>Executando seeders...</info>');
        $this->phinx->run('seed:run');

        return Command::SUCCESS;
    }
}
