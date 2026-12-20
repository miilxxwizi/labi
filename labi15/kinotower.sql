CREATE DATABASE IF NOT EXISTS kinotower CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kinotower;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS nurmagambetov_ratings, nurmagambetov_reviews, nurmagambetov_categories_films,
    nurmagambetov_films, nurmagambetov_categories, nurmagambetov_users,
    nurmagambetov_countries, nurmagambetov_genders;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE nurmagambetov_genders (
    id TINYINT NOT NULL AUTO_INCREMENT,
    name VARCHAR(10) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE nurmagambetov_countries (
    id SMALLINT NOT NULL AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE nurmagambetov_users (
    id INT NOT NULL AUTO_INCREMENT,
    fio VARCHAR(150) NOT NULL,
    birthday DATE NULL,
    gender_id TINYINT NOT NULL,
    email VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (gender_id) REFERENCES nurmagambetov_genders (id)
) ENGINE=InnoDB;

CREATE TABLE nurmagambetov_categories (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    parent_id INT NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (parent_id) REFERENCES nurmagambetov_categories (id)
) ENGINE=InnoDB;

CREATE TABLE nurmagambetov_films (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    country_id SMALLINT NOT NULL,
    duration SMALLINT UNSIGNED NOT NULL,
    year_of_issue YEAR NOT NULL,
    age TINYINT UNSIGNED NOT NULL,
    link_img VARCHAR(255) NULL,
    link_kinopoisk VARCHAR(255) NULL,
    link_video VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (country_id) REFERENCES nurmagambetov_countries (id)
) ENGINE=InnoDB;

CREATE TABLE nurmagambetov_categories_films (
    id INT NOT NULL AUTO_INCREMENT,
    category_id INT NOT NULL,
    film_id INT NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (category_id) REFERENCES nurmagambetov_categories (id),
    FOREIGN KEY (film_id) REFERENCES nurmagambetov_films (id)
) ENGINE=InnoDB;

CREATE TABLE nurmagambetov_reviews (
    id INT NOT NULL AUTO_INCREMENT,
    film_id INT NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME NOT NULL,
    is_approved TINYINT NOT NULL DEFAULT 0,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (film_id) REFERENCES nurmagambetov_films (id),
    FOREIGN KEY (user_id) REFERENCES nurmagambetov_users (id)
) ENGINE=InnoDB;

CREATE TABLE nurmagambetov_ratings (
    id INT NOT NULL AUTO_INCREMENT,
    film_id INT NOT NULL,
    user_id INT NOT NULL,
    ball TINYINT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (film_id) REFERENCES nurmagambetov_films (id),
    FOREIGN KEY (user_id) REFERENCES nurmagambetov_users (id)
) ENGINE=InnoDB;

INSERT INTO nurmagambetov_genders (name) VALUES
('Мужской'), ('Женский'), ('Другой'), ('Не указан'), ('Скрыт');

INSERT INTO nurmagambetov_countries (name) VALUES
('Россия'), ('США'), ('Казахстан'), ('Франция'), ('Япония');

INSERT INTO nurmagambetov_users (fio, birthday, gender_id, email, password, created_at, deleted_at) VALUES
('Иванов Иван Иванович', '2001-04-12', 1, 'ivanov@mail.ru', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdEMLT83E1KDmUhCy', '2026-11-01 10:00:00', NULL),
('Смирнова Анна Олеговна', '1999-09-30', 2, 'anna@gmail.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdEMLT83E1KDmUhCy', '2026-11-02 12:30:00', NULL),
('Ким Олег Сергеевич', NULL, 1, 'kim@yandex.ru', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdEMLT83E1KDmUhCy', '2026-11-03 09:15:00', NULL),
('Ахметова Дана Маратовна', '2003-01-05', 2, 'dana@mail.kz', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdEMLT83E1KDmUhCy', '2026-11-04 18:45:00', NULL),
('Петров Павел Андреевич', '1995-07-21', 1, 'petrov@mail.ru', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdEMLT83E1KDmUhCy', '2026-11-05 20:00:00', '2026-12-01 08:00:00');

INSERT INTO nurmagambetov_categories (name, parent_id, deleted_at) VALUES
('Фильмы', NULL, NULL),
('Мультфильмы', NULL, NULL),
('Комедия', 1, NULL),
('Фантастика', 1, NULL),
('Аниме', 2, NULL);

INSERT INTO nurmagambetov_films (name, country_id, duration, year_of_issue, age, link_img, link_kinopoisk, link_video, created_at, deleted_at) VALUES
('Брат', 1, 96, 1997, 16, 'img/brat.jpg', 'https://www.kinopoisk.ru/film/41519/', 'video/brat.mp4', '2026-11-10 10:00:00', NULL),
('Интерстеллар', 2, 169, 2014, 12, 'img/interstellar.jpg', 'https://www.kinopoisk.ru/film/258687/', 'video/interstellar.mp4', '2026-11-10 10:05:00', NULL),
('Кочевник', 3, 112, 2005, 12, 'img/nomad.jpg', NULL, 'video/nomad.mp4', '2026-11-10 10:10:00', NULL),
('1+1', 4, 112, 2011, 16, 'img/intouchables.jpg', 'https://www.kinopoisk.ru/film/535341/', 'video/intouchables.mp4', '2026-11-10 10:15:00', NULL),
('Унесённые призраками', 5, 125, 2001, 6, NULL, 'https://www.kinopoisk.ru/film/370/', 'video/spirited.mp4', '2026-11-10 10:20:00', NULL);

INSERT INTO nurmagambetov_categories_films (category_id, film_id) VALUES
(1, 1), (4, 2), (1, 3), (3, 4), (5, 5), (2, 5);

INSERT INTO nurmagambetov_reviews (film_id, user_id, message, created_at, is_approved, deleted_at) VALUES
(1, 1, 'Классика, смотрел много раз.', '2026-11-12 14:00:00', 1, NULL),
(2, 2, 'Очень красивый фильм, музыка супер.', '2026-11-12 15:30:00', 1, NULL),
(3, 4, 'Интересно посмотреть про историю.', '2026-11-13 11:00:00', 0, NULL),
(4, 3, 'Добрая и смешная история.', '2026-11-14 19:20:00', 1, NULL),
(5, 2, 'Любимый мультфильм.', '2026-11-15 21:10:00', 0, NULL);

INSERT INTO nurmagambetov_ratings (film_id, user_id, ball, created_at) VALUES
(1, 1, 9, '2026-11-12 14:01:00'),
(2, 2, 10, '2026-11-12 15:31:00'),
(3, 4, 7, '2026-11-13 11:01:00'),
(4, 3, 9, '2026-11-14 19:21:00'),
(5, 2, 10, '2026-11-15 21:11:00');
