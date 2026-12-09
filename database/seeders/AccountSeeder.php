<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'code' => '1070',
                'name' => 'TOTAL CASH INFLOW',
                'budget_mode' => 'sum_children',
                'children' => [
                    [
                        'code' => '1000',
                        'name' => 'INTERNAL CASH GENERATION',
                        'budget_mode' => 'sum_children',
                        'children' => [
                            [
                                'code' => '1001',
                                'name' => 'Collection from Consumer Accounts Receivable',
                                'budget_mode' => 'sum_children',
                                'children' => [
                                    [
                                        'code' => '1002',
                                        'name' => 'From Power Bills',
                                    ],
                                    [
                                        'code' => '1004',
                                        'name' => 'From RFSC',
                                    ],
                                    [
                                        'code' => '1007',
                                        'name' => 'From Universal Charges',
                                        'budget_mode' => 'sum_children',
                                        'children' => [
                                            [
                                                'code' => '1008',
                                                'name' => 'Missionary Electrification',
                                            ],
                                            [
                                                'code' => '1009',
                                                'name' => 'RE Developers Cash Incentives',
                                            ],
                                            [
                                                'code' => '1010',
                                                'name' => 'Environmental Charge',
                                            ],
                                            [
                                                'code' => '1011',
                                                'name' => 'NPC Stranded Contract Costs',
                                            ],
                                            [
                                                'code' => '1012',
                                                'name' => 'NPC Stranded Debt',
                                            ],
                                            [
                                                'code' => '1013',
                                                'name' => 'Others',
                                            ],
                                        ],
                                    ],
                                    [
                                        'code' => '1015',
                                        'name' => 'From FIT ALL',
                                    ],
                                    [
                                        'code' => '1016',
                                        'name' => 'From VAT',
                                    ],
                                    [
                                        'code' => '1017',
                                        'name' => 'Other Taxes',
                                    ],
                                ],
                            ],
                            [
                                'code' => '1019',
                                'name' => 'Other Revenue',
                                'budget_mode' => 'sum_children',
                                'children' => [
                                    [
                                        'code' => '1020',
                                        'name' => 'Reconnection and Other Fees',
                                    ],
                                    [
                                        'code' => '1021',
                                        'name' => 'Interest Income',
                                    ],
                                    [
                                        'code' => '1022',
                                        'name' => 'Others',
                                    ],
                                ],
                            ],
                            [
                                'code' => '1040',
                                'name' => 'Loans',
                                'budget_mode' => 'sum_children',
                                'children' => [
                                    [
                                        'code' => '1041',
                                        'name' => 'Loans from NEA',
                                    ],
                                    [
                                        'code' => '1042',
                                        'name' => 'Loans from Banks',
                                    ],
                                    [
                                        'code' => '1043',
                                        'name' => 'Loans from Other Financial Institutions',
                                    ],
                                    [
                                        'code' => '1044',
                                        'name' => 'Loans from Other Sources',
                                    ],
                                ],
                            ],
                            [
                                'code' => '1060',
                                'name' => 'Subsidy',
                            ],
                            [
                                'code' => '1063',
                                'name' => 'Proceeds from CDA Share Capital',
                            ],
                            [
                                'code' => '1064',
                                'name' => 'Transfer of Funds',
                            ],
                            [
                                'code' => '1065',
                                'name' => 'Other Receipts',
                            ],
                        ],
                    ],
                ]
            ],
            
            // [
            //     'code' => '1075',
            //     'name' => '',
            // ],
            [
                'code' => '6000',
                'name' => 'TOTAL CASH OUTFLOW',
                'budget_mode' => 'sum_children',
                'children' => [
                    [
                        'code' => '2040',
                        'name' => 'Total Cash for Operations',
                        'budget_mode' => 'sum_children',
                        'children' => [
                            [
                                'code' => '2000',
                                'name' => 'CASH FOR OPERATIONS',
                                'budget_mode' => 'sum_children',
                                'children' => [
                                    [
                                        'code' => '2001',
                                        'name' => 'Cost of Power',
                                    ],
                                    [
                                        'code' => '2015',
                                        'name' => 'Non-Power Cost',
                                        'budget_mode' => 'sum_children',
                                        'children' => [
                                            [
                                                'code' => '2019',
                                                'name' => 'Salaries and Wages',
                                            ],
                                            [
                                                'code' => '2020',
                                                'name' => 'SSS/PHIC/ECC/HDMF',
                                            ],
                                            [
                                                'code' => '2021',
                                                'name' => 'Employees Benefits',
                                            ],
                                            [
                                                'code' => '2022',
                                                'name' => 'Utilities',
                                            ],
                                            [
                                                'code' => '2023',
                                                'name' => 'Office Materials and Supplies',
                                            ],
                                            [
                                                'code' => '2024',
                                                'name' => 'Travel',
                                            ],
                                            [
                                                'code' => '2025',
                                                'name' => 'Transportation',
                                            ],
                                            [
                                                'code' => '2026',
                                                'name' => 'Repairs and Maintenance',
                                            ],
                                            [
                                                'code' => '2027',
                                                'name' => 'Directors Per Diem',
                                            ],
                                            [
                                                'code' => '2029',
                                                'name' => 'Allowances/ Representations',
                                            ],
                                            [
                                                'code' => '2030',
                                                'name' => 'Outside Professional Services',
                                            ],
                                            [
                                                'code' => '2035',
                                                'name' => 'Seminars/ Trainings',
                                            ],
                                            [
                                                'code' => '2036',
                                                'name' => 'Institutional Activities',
                                            ],
                                            [
                                                'code' => '2037',
                                                'name' => 'Insurance/ Registration',
                                            ],
                                            [
                                                'code' => '2038',
                                                'name' => 'Sundries',
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ]
                    ],
                    [
                        'code' => '2068',
                        'name' => 'Total Cash for Debt Service',
                        'budget_mode' => 'sum_children',
                        'children' => [
                            [
                                'code' => '2060',
                                'name' => 'CASH FOR DEBT SERVICE',
                                'budget_mode' => 'sum_children',
                                'children' => [
                                    [
                                        'code' => '2061',
                                        'name' => 'NEA',
                                    ],
                                    [
                                        'code' => '2062',
                                        'name' => 'Banks',
                                    ],
                                    [
                                        'code' => '2064',
                                        'name' => 'Other Financial Institutions',
                                    ],
                                    [
                                        'code' => '2065',
                                        'name' => 'Power Suppliers',
                                    ],
                                    [
                                        'code' => '2066',
                                        'name' => 'Accounts Payable - Others',
                                    ],
                                ],
                            ],
                        ]
                    ],
                    [
                        'code' => '2100',
                        'name' => 'Total Cash for Other Uses',
                        'budget_mode' => 'sum_children',
                        'children' => [
                            [
                                'code' => '2070',
                                'name' => 'CASH FOR OTHER USES',
                                'budget_mode' => 'sum_children',
                                'children' => [
                                    [
                                        'code' => '2071',
                                        'name' => 'Universal Charge',
                                        'budget_mode' => 'sum_children',
                                        'children' => [
                                            [
                                                'code' => '2072',
                                                'name' => 'Missionary Electrification',
                                            ],
                                            [
                                                'code' => '2073',
                                                'name' => 'RE Developers Cash Incentives',
                                            ],
                                            [
                                                'code' => '2074',
                                                'name' => 'Environmental Charge',
                                            ],
                                            [
                                                'code' => '2076',
                                                'name' => 'NPC Stranded Contract Costs',
                                            ],
                                            [
                                                'code' => '2077',
                                                'name' => 'NPC Stranded Debt',
                                            ],
                                            [
                                                'code' => '2078',
                                                'name' => 'Others',
                                            ],
                                        ],
                                    ],
                                    [
                                        'code' => '2080',
                                        'name' => 'FIT ALL',
                                    ],
                                    [
                                        'code' => '2081',
                                        'name' => 'VAT',
                                    ],
                                    [
                                        'code' => '2085',
                                        'name' => 'Other Taxes',
                                    ],
                                    [
                                        'code' => '2086',
                                        'name' => 'Refunds',
                                    ],
                                    [
                                        'code' => '2087',
                                        'name' => 'Others',
                                    ],
                                ],
                            ],
                        ]
                    ],
                    [
                        'code' => '5010',
                        'name' => 'Total Cash for Capital Expenditures',
                        'budget_mode' => 'sum_children',
                        'children' => [
                            [
                                'code' => '5000',
                                'name' => 'CASH FOR CAPITAL EXPENDITURES',
                                'budget_mode' => 'sum_children',
                                'children' => [
                                    [
                                        'code' => '5001',
                                        'name' => 'Network Assets (Subsidy)',
                                    ],
                                    [
                                        'code' => '5002',
                                        'name' => 'Network Assets',
                                    ],
                                    [
                                        'code' => '5003',
                                        'name' => 'Non-network Assets',
                                    ],
                                ]
                            ]
                        ]
                    ],
                ]
            ],
            [
                'code' => '7020',
                'name' => 'Total Cash for Sinking Funds',
                'budget_mode' => 'sum_children',
                'children' => [
                    [
                        'code' => '7000',
                        'name' => 'CASH FOR SINKING FUND',
                        'budget_mode' => 'sum_children',
                        'children' => [
                            [
                                'code' => '7001',
                                'name' => 'RFSC',
                            ],
                            [
                                'code' => '7002',
                                'name' => 'Security Deposit',
                            ],
                            [
                                'code' => '7003',
                                'name' => 'Separation/ Retirement',
                            ],
                            [
                                'code' => '7004',
                                'name' => 'Investment in Asso. Organizations',
                            ],
                            [
                                'code' => '7005',
                                'name' => 'Extraordinary Losses',
                            ],
                            [
                                'code' => '7006',
                                'name' => 'Subsidy Fund',
                            ],
                            [
                                'code' => '7009',
                                'name' => 'Others',
                            ],
                        ]
                    ]
                ]
            ],
            [
                'code' => '7050',
                'name' => 'CASH AFTER SINKING FUND',
            ],
            [
                'code' => '8002',
                'name' => 'CASH BALANCE, BEGINNING',
            ],
            [
                'code' => '9000',
                'name' => 'CASH BALANCE, END',
            ],
        ];

        foreach ($accounts as $account) {
            $this->seedAccount($account);
        }
    }

    private function seedAccount(
        array $account,
        ?int $parentId = null
    ): void {
        $children = $account['children'] ?? [];

        $record = Account::updateOrCreate(
            ['code' => $account['code']],
            [
                'parent_id' => $parentId,
                'name' => $account['name'],
                'budget_mode' => $account['budget_mode'] ?? 'manual',
                // 'cash_flow' => $account['cash_flow'],
                // 'approved_budget' => $account['approved_budget'] ?? 0,
            ]
        );

        foreach ($children as $child) {
            $this->seedAccount($child, $record->id);
        }
    }
}
