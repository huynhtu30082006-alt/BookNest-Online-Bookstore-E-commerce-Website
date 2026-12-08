--
-- PostgreSQL database dump
--

\restrict 8EhCSPPMoSzYHmzPYkiDZCJnbCZhaLMHXe9RolDcGbcdO9gL1f0rjp8yNq4ZjlX

-- Dumped from database version 18.4 (Homebrew)
-- Dumped by pg_dump version 18.4 (Homebrew)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Data for Name: categories; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.categories (id, name, slug, description, is_active, created_at, updated_at) FROM stdin;
1	Literature	literature	Novels, short stories and classic literature.	t	2026-12-08 11:30:25	2026-12-08 11:30:25
2	Self-development	self-development	Books on habits, mindset and career growth.	t	2026-12-08 11:30:25	2026-12-08 11:30:25
3	Textbooks & IT	textbooks-it	Textbooks and programming / IT references.	t	2026-12-08 11:30:25	2026-12-08 11:30:25
4	Foreign languages	foreign-languages	English, Japanese and Korean learning materials.	t	2026-12-08 11:30:25	2026-12-08 11:30:25
\.


--
-- Data for Name: coupons; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.coupons (id, code, discount_value, min_order_value, is_active, created_at, updated_at) FROM stdin;
1	WELCOME25	25000	200000	t	2026-12-08 11:30:25	2026-12-08 11:30:25
2	BOOK50	50000	500000	t	2026-12-08 11:30:25	2026-12-08 11:30:25
3	EXPIRED10	10000	0	f	2026-12-08 11:30:25	2026-12-08 11:30:25
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2026_11_15_000001_add_profile_fields_to_users_table	1
5	2026_11_15_000002_create_categories_table	1
6	2026_11_15_000003_create_products_table	1
7	2026_11_15_000004_create_coupons_table	1
8	2026_11_15_000005_create_orders_table	1
9	2026_11_15_000006_create_order_items_table	1
10	2026_12_07_150144_add_is_active_to_users_table	2
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, phone, address, role, is_active) FROM stdin;
1	Lan Nguyen	lan@example.com	\N	$2y$12$x0axVEXL/Q8lx439Mbaq0uqvy0RxOnl5/GtPnuNekfidXoz2ZS24G	eibZFk58NbZJnpVmgVoT43lLKjtMG4F6gA7wl2Eg3fOKX889PjKhOCZnq09B	2026-12-08 11:30:25	2026-12-08 11:30:25	+84901234567	12 Nguyen Van Bao, Go Vap District, Ho Chi Minh City	customer	t
2	BookNest Admin	admin@booknest.test	\N	$2y$12$tBp4VS5DJ522/kPpVM7UCugn7D.0MmuXty88DxZZl.5BY.lCKcf9m	jDJFTT6M12HbrWpwWiBcmqTPGXU84Gugs4zjzUsLRo5vh4tSQR885Q3gR6FK	2026-12-08 11:30:25	2026-12-08 11:30:25	+84900000000	\N	admin	t
\.


--
-- Data for Name: orders; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.orders (id, user_id, coupon_id, guest_name, guest_email, guest_phone, guest_address, subtotal, discount, delivery_fee, status, payment_method, payment_status, created_at, updated_at) FROM stdin;
3	1	\N	Lan Nguyen	lan@example.com	+84901234567	12 Nguyen Van Bao, Go Vap District, Ho Chi Minh City	110000	0	30000	Completed	cod	Paid	2026-12-08 11:49:30	2026-12-08 11:51:39
1	1	\N	Lan Nguyen	lan@example.com	+84901234567	12 Nguyen Van Bao, Go Vap District, Ho Chi Minh City	193000	0	30000	Cancelled	card	Refunded	2026-12-08 11:47:24	2026-12-08 11:52:00
2	1	\N	Lan Nguyen	lan@example.com	+84901234567	12 Nguyen Van Bao, Go Vap District, Ho Chi Minh City	562000	0	30000	Shipping	cod	Unpaid	2026-12-08 11:47:50	2026-12-08 11:52:09
\.


--
-- Data for Name: products; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.products (id, category_id, name, author, description, guest_price, member_price, stock, image_url, status, created_at, updated_at) FROM stdin;
2	1	Mắt Biếc	Nguyễn Nhật Ánh	Mắt Biếc by Nguyễn Nhật Ánh.	98000	88000	35	\N	active	2026-12-08 11:30:25	2026-12-08 11:30:25
3	1	Cho Tôi Xin Một Vé Đi Tuổi Thơ	Nguyễn Nhật Ánh	Cho Tôi Xin Một Vé Đi Tuổi Thơ by Nguyễn Nhật Ánh.	86000	77000	30	\N	active	2026-12-08 11:30:25	2026-12-08 11:30:25
4	1	The Little Prince	Antoine de Saint-Exupéry	The Little Prince by Antoine de Saint-Exupéry.	110000	99000	25	\N	active	2026-12-08 11:30:25	2026-12-08 11:30:25
5	2	Atomic Habits	James Clear	Atomic Habits by James Clear.	189000	169000	50	\N	active	2026-12-08 11:30:25	2026-12-08 11:30:25
6	2	Đắc Nhân Tâm	Dale Carnegie	Đắc Nhân Tâm by Dale Carnegie.	98000	88000	60	\N	active	2026-12-08 11:30:25	2026-12-08 11:30:25
7	2	Deep Work	Cal Newport	Deep Work by Cal Newport.	175000	158000	18	\N	active	2026-12-08 11:30:25	2026-12-08 11:30:25
8	3	Clean Code	Robert C. Martin	Clean Code by Robert C. Martin.	320000	288000	15	\N	active	2026-12-08 11:30:25	2026-12-08 11:30:25
9	3	Introduction to Algorithms	Thomas H. Cormen	Introduction to Algorithms by Thomas H. Cormen.	650000	585000	8	\N	active	2026-12-08 11:30:25	2026-12-08 11:30:25
12	4	Minna no Nihongo – Sơ cấp 1	Nhiều tác giả	Minna no Nihongo – Sơ cấp 1 by Nhiều tác giả.	145000	130000	0	\N	active	2026-12-08 11:30:25	2026-12-08 11:30:25
10	3	Laravel: Up & Running	Matt Stauffer	Laravel: Up & Running by Matt Stauffer.	410000	369000	11	\N	active	2026-12-08 11:30:25	2026-12-08 11:47:50
1	1	Dế Mèn Phiêu Lưu Ký	Tô Hoài	Dế Mèn Phiêu Lưu Ký by Tô Hoài.	62000	55000	38	\N	active	2026-12-08 11:30:25	2026-12-08 11:49:30
11	4	English Grammar in Use	Raymond Murphy	English Grammar in Use by Raymond Murphy.	215000	193000	44	\N	active	2026-12-08 11:30:25	2026-12-08 11:52:00
\.


--
-- Data for Name: order_items; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.order_items (id, order_id, product_id, quantity, price, created_at, updated_at) FROM stdin;
1	1	11	1	193000	2026-12-08 11:47:24	2026-12-08 11:47:24
2	2	11	1	193000	2026-12-08 11:47:50	2026-12-08 11:47:50
3	2	10	1	369000	2026-12-08 11:47:50	2026-12-08 11:47:50
4	3	1	2	55000	2026-12-08 11:49:30	2026-12-08 11:49:30
\.


--
-- Name: categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.categories_id_seq', 4, true);


--
-- Name: coupons_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.coupons_id_seq', 3, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 10, true);


--
-- Name: order_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.order_items_id_seq', 4, true);


--
-- Name: orders_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.orders_id_seq', 3, true);


--
-- Name: products_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.products_id_seq', 12, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_seq', 2, true);


--
-- PostgreSQL database dump complete
--

\unrestrict 8EhCSPPMoSzYHmzPYkiDZCJnbCZhaLMHXe9RolDcGbcdO9gL1f0rjp8yNq4ZjlX

