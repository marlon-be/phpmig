<?php

namespace Phpmig\Migration;

use Mockery as m;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Helper\QuestionHelper;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ConfirmationQuestion;
use Symfony\Component\Console\Question\Question;

class MigrationTest extends TestCase
{
    /**
     * @var OutputInterface|m\MockInterface
     */
    private $migrationOutput;

    /**
     * @var InputInterface|m\MockInterface
     */
    private $migrationInput;

    /**
     * @var QuestionHelper|m\MockInterface
     */
    private $migrationQuestionHelper;

    /**
     * @var Migration
     */
    private $migration;

    public function setUp(): void
    {
        $this->migrationOutput = m::mock('Symfony\Component\Console\Output\OutputInterface')->shouldIgnoreMissing();
        $this->migrationInput = m::mock('Symfony\Component\Console\Input\InputInterface')->shouldIgnoreMissing();
        $this->migrationQuestionHelper = m::mock('Symfony\Component\Console\Helper\QuestionHelper')->shouldIgnoreMissing();

        $this->migration = new Migration(1);
        $this->migration->setOutput($this->migrationOutput);
        $this->migration->setInput($this->migrationInput);
        $this->migration->setQuestionHelper($this->migrationQuestionHelper);
    }

    /**
     * @test
     */
    public function shouldAskForInput()
    {
        $question = 'Wat?';
        $default = 'huh?';
        $ans = 'dave';

        $this->migrationQuestionHelper->shouldReceive('ask')
            ->with(
                $this->migrationInput,
                $this->migrationOutput,
                m::on(function ($q) use ($question, $default) {
                    return $q instanceof Question
                        && $q->getQuestion() === $question
                        && $q->getDefault() === $default;
                })
            )
            ->andReturn($ans)
            ->once();

        $this->assertEquals($ans, $this->migration->ask($question, $default));
    }

    /**
     * @test
     */
    public function shouldAskForConfirmation()
    {
        $question = 'Wat?';
        $default = true;
        $ans = 'dave';

        $this->migrationQuestionHelper->shouldReceive('ask')
            ->with(
                $this->migrationInput,
                $this->migrationOutput,
                m::on(function ($q) use ($question, $default) {
                    return $q instanceof ConfirmationQuestion
                        && $q->getQuestion() === $question
                        && $q->getDefault() === $default;
                })
            )
            ->andReturn($ans)
            ->once();

        $this->assertEquals($ans, $this->migration->confirm($question, $default));
    }

    /**
     * @test
     */
    public function shouldRetrieveServices()
    {
        $this->migration->setContainer(new \ArrayObject(array('service' => 123)));
        $this->assertEquals(123, $this->migration->get('service'));
    }

    public function testMigrationVersion()
    {
        $this->assertEquals(1, $this->migration->getVersion());
    }

}
