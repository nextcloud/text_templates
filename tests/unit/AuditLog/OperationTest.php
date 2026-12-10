<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\TextTemplates\Tests\AuditLog;

use OCA\TextTemplates\AuditLog\Operation;
use PHPUnit\Framework\TestCase;

class OperationTest extends TestCase {
	public function testOperationIdsMatchServerFormat(): void {
		foreach (Operation::cases() as $operation) {
			$this->assertMatchesRegularExpression('/^[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*$/', $operation->value);
			$this->assertStringStartsWith('text_templates.', $operation->value);
		}
	}

	public function testEventCarriesMessageParametersAndOperation(): void {
		$event = Operation::AdminTemplateCreated->event('Admin text template %s was created', ['templateId' => 7]);

		$this->assertSame('Admin text template %s was created', $event->getLogMessage());
		$this->assertSame(['templateId' => 7], $event->getParameters());
		$this->assertFalse($event->getObfuscateParameters());
		if (method_exists($event, 'getOperation')) {
			$this->assertSame(Operation::AdminTemplateCreated->value, $event->getOperation());
		}
	}

	public function testNullParameterBecomesEmptyString(): void {
		$event = Operation::AdminTemplateDeleted->event('%s', ['templateId' => null]);

		$this->assertSame(['templateId' => ''], $event->getParameters());
	}
}
