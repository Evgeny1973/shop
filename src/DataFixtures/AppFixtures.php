<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Model\Company\Entity\Company;
use App\Model\Company\Entity\Id as CompanyId;
use App\Model\Vacancy\Entity\Id as VacancyId;
use App\Model\Vacancy\Entity\Vacancy;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    private const array COMPANY_NAMES = [
        'ООО ТехноСофт',
        'АО Инновации',
        'ЗАО ВебСтудия',
        'ООО Диджитал Решения',
        'АО КиберСистемы',
        'ООО Программные Технологии',
        'ЗАО IT Консалтинг',
        'ООО Разработка Плюс',
        'АО Технологический Центр',
        'ООО СофтДев',
    ];

    private const array VACANCY_TITLES = [
        'PHP разработчик',
        'JavaScript разработчик',
        'Python разработчик',
        'Java разработчик',
        'Frontend разработчик',
        'Backend разработчик',
        'Fullstack разработчик',
        'DevOps инженер',
        'QA инженер',
        'Системный администратор',
        'Архитектор ПО',
        'Team Lead',
        'Senior разработчик',
        'Middle разработчик',
        'Junior разработчик',
        'React разработчик',
        'Vue.js разработчик',
        'Node.js разработчик',
        'Symfony разработчик',
        'Laravel разработчик',
        'Docker инженер',
        'Kubernetes инженер',
        'База данных администратор',
        'Мобильный разработчик',
        'iOS разработчик',
        'Android разработчик',
        'UI/UX дизайнер',
        'Веб-дизайнер',
        'Продуктовый менеджер',
        'Проектный менеджер',
        'Бизнес-аналитик',
        'Системный аналитик',
        'Технический писатель',
        'SEO специалист',
        'Маркетолог',
        'SMM менеджер',
        'Контент-менеджер',
        'HR менеджер',
        'Рекрутер',
        'Бухгалтер',
        'Финансовый аналитик',
        'Менеджер по продажам',
        'Клиентский менеджер',
        'Специалист по поддержке',
        'Техническая поддержка',
        'Сетевой инженер',
        'Информационная безопасность',
        'Криптограф',
        'Машинное обучение инженер',
        'Data Scientist',
    ];

    public function load(ObjectManager $manager): void
    {
        $companies = [];

        for ($i = 0; $i < 10; $i++) {
            $company = Company::fromBlank(
                CompanyId::next(),
                self::COMPANY_NAMES[$i]
            );
            $manager->persist($company);
            
            $companies[] = $company;
        }

        for ($i = 0; $i < 50; $i++) {
            $randomCompany = $companies[array_rand($companies)];
            $randomTitle = self::VACANCY_TITLES[array_rand(self::VACANCY_TITLES)];

            $vacancy = new Vacancy(
                VacancyId::next(),
                $randomTitle,
                $randomCompany
            );

            $manager->persist($vacancy);
        }

        $manager->flush();
    }
}
