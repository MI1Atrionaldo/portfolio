--
-- PostgreSQL database dump
--

-- Dumped from database version 14.5
-- Dumped by pg_dump version 14.5

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_student_id_foreign;
ALTER TABLE IF EXISTS ONLY public.student_quiz_attempts DROP CONSTRAINT IF EXISTS student_quiz_attempts_student_id_foreign;
ALTER TABLE IF EXISTS ONLY public.student_quiz_attempts DROP CONSTRAINT IF EXISTS student_quiz_attempts_quiz_id_foreign;
ALTER TABLE IF EXISTS ONLY public.spp_payments DROP CONSTRAINT IF EXISTS spp_payments_student_id_foreign;
ALTER TABLE IF EXISTS ONLY public.quizzes DROP CONSTRAINT IF EXISTS quizzes_learning_material_id_foreign;
ALTER TABLE IF EXISTS ONLY public.quiz_questions DROP CONSTRAINT IF EXISTS quiz_questions_quiz_id_foreign;
ALTER TABLE IF EXISTS ONLY public.material_orders DROP CONSTRAINT IF EXISTS material_orders_learning_material_id_foreign;
ALTER TABLE IF EXISTS ONLY public.grades DROP CONSTRAINT IF EXISTS grades_student_id_foreign;
ALTER TABLE IF EXISTS ONLY public.daily_attendances DROP CONSTRAINT IF EXISTS daily_attendances_student_id_foreign;
ALTER TABLE IF EXISTS ONLY public.attendances DROP CONSTRAINT IF EXISTS attendances_student_id_foreign;
ALTER TABLE IF EXISTS ONLY public.articles DROP CONSTRAINT IF EXISTS articles_author_id_foreign;
DROP INDEX IF EXISTS public.students_status_level_idx;
DROP INDEX IF EXISTS public.students_name_idx;
DROP INDEX IF EXISTS public.spp_status_year_month_idx;
DROP INDEX IF EXISTS public.spp_payments_year_month_index;
DROP INDEX IF EXISTS public.spp_payment_date_idx;
DROP INDEX IF EXISTS public.sessions_user_id_index;
DROP INDEX IF EXISTS public.sessions_last_activity_index;
DROP INDEX IF EXISTS public.material_orders_payment_status_access_token_index;
DROP INDEX IF EXISTS public.jobs_queue_index;
DROP INDEX IF EXISTS public.grades_student_published_idx;
DROP INDEX IF EXISTS public.failed_jobs_connection_queue_failed_at_index;
DROP INDEX IF EXISTS public.daily_attendances_attendance_date_status_index;
DROP INDEX IF EXISTS public.cash_type_category_idx;
DROP INDEX IF EXISTS public.cash_transactions_type_transaction_date_index;
DROP INDEX IF EXISTS public.cash_transactions_transaction_date_index;
DROP INDEX IF EXISTS public.cache_locks_expiration_index;
DROP INDEX IF EXISTS public.cache_expiration_index;
DROP INDEX IF EXISTS public.articles_is_published_published_at_index;
DROP INDEX IF EXISTS public.articles_category_index;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_pkey;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_email_unique;
ALTER TABLE IF EXISTS ONLY public.students DROP CONSTRAINT IF EXISTS students_pkey;
ALTER TABLE IF EXISTS ONLY public.students DROP CONSTRAINT IF EXISTS students_nis_unique;
ALTER TABLE IF EXISTS ONLY public.student_quiz_attempts DROP CONSTRAINT IF EXISTS student_quiz_attempts_pkey;
ALTER TABLE IF EXISTS ONLY public.spp_payments DROP CONSTRAINT IF EXISTS spp_payments_student_id_month_year_unique;
ALTER TABLE IF EXISTS ONLY public.spp_payments DROP CONSTRAINT IF EXISTS spp_payments_pkey;
ALTER TABLE IF EXISTS ONLY public.spp_payments DROP CONSTRAINT IF EXISTS spp_payments_invoice_number_unique;
ALTER TABLE IF EXISTS ONLY public.sessions DROP CONSTRAINT IF EXISTS sessions_pkey;
ALTER TABLE IF EXISTS ONLY public.quizzes DROP CONSTRAINT IF EXISTS quizzes_pkey;
ALTER TABLE IF EXISTS ONLY public.quiz_questions DROP CONSTRAINT IF EXISTS quiz_questions_pkey;
ALTER TABLE IF EXISTS ONLY public.projects DROP CONSTRAINT IF EXISTS projects_pkey;
ALTER TABLE IF EXISTS ONLY public.password_reset_tokens DROP CONSTRAINT IF EXISTS password_reset_tokens_pkey;
ALTER TABLE IF EXISTS ONLY public.migrations DROP CONSTRAINT IF EXISTS migrations_pkey;
ALTER TABLE IF EXISTS ONLY public.material_orders DROP CONSTRAINT IF EXISTS material_orders_pkey;
ALTER TABLE IF EXISTS ONLY public.material_orders DROP CONSTRAINT IF EXISTS material_orders_order_code_unique;
ALTER TABLE IF EXISTS ONLY public.material_orders DROP CONSTRAINT IF EXISTS material_orders_access_token_unique;
ALTER TABLE IF EXISTS ONLY public.learning_materials DROP CONSTRAINT IF EXISTS learning_materials_pkey;
ALTER TABLE IF EXISTS ONLY public.jobs DROP CONSTRAINT IF EXISTS jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.job_batches DROP CONSTRAINT IF EXISTS job_batches_pkey;
ALTER TABLE IF EXISTS ONLY public.grades DROP CONSTRAINT IF EXISTS grades_pkey;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_uuid_unique;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.daily_attendances DROP CONSTRAINT IF EXISTS daily_attendances_student_id_attendance_date_unique;
ALTER TABLE IF EXISTS ONLY public.daily_attendances DROP CONSTRAINT IF EXISTS daily_attendances_pkey;
ALTER TABLE IF EXISTS ONLY public.cash_transactions DROP CONSTRAINT IF EXISTS cash_transactions_transaction_code_unique;
ALTER TABLE IF EXISTS ONLY public.cash_transactions DROP CONSTRAINT IF EXISTS cash_transactions_pkey;
ALTER TABLE IF EXISTS ONLY public.cache DROP CONSTRAINT IF EXISTS cache_pkey;
ALTER TABLE IF EXISTS ONLY public.cache_locks DROP CONSTRAINT IF EXISTS cache_locks_pkey;
ALTER TABLE IF EXISTS ONLY public.attendances DROP CONSTRAINT IF EXISTS attendances_pkey;
ALTER TABLE IF EXISTS ONLY public.articles DROP CONSTRAINT IF EXISTS articles_slug_unique;
ALTER TABLE IF EXISTS ONLY public.articles DROP CONSTRAINT IF EXISTS articles_pkey;
ALTER TABLE IF EXISTS public.users ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.students ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.student_quiz_attempts ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.spp_payments ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.quizzes ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.quiz_questions ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.projects ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.migrations ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.material_orders ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.learning_materials ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.jobs ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.grades ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.failed_jobs ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.daily_attendances ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.cash_transactions ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.attendances ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.articles ALTER COLUMN id DROP DEFAULT;
DROP SEQUENCE IF EXISTS public.users_id_seq;
DROP TABLE IF EXISTS public.users;
DROP SEQUENCE IF EXISTS public.students_id_seq;
DROP TABLE IF EXISTS public.students;
DROP SEQUENCE IF EXISTS public.student_quiz_attempts_id_seq;
DROP TABLE IF EXISTS public.student_quiz_attempts;
DROP SEQUENCE IF EXISTS public.spp_payments_id_seq;
DROP TABLE IF EXISTS public.spp_payments;
DROP TABLE IF EXISTS public.sessions;
DROP SEQUENCE IF EXISTS public.quizzes_id_seq;
DROP TABLE IF EXISTS public.quizzes;
DROP SEQUENCE IF EXISTS public.quiz_questions_id_seq;
DROP TABLE IF EXISTS public.quiz_questions;
DROP SEQUENCE IF EXISTS public.projects_id_seq;
DROP TABLE IF EXISTS public.projects;
DROP TABLE IF EXISTS public.password_reset_tokens;
DROP SEQUENCE IF EXISTS public.migrations_id_seq;
DROP TABLE IF EXISTS public.migrations;
DROP SEQUENCE IF EXISTS public.material_orders_id_seq;
DROP TABLE IF EXISTS public.material_orders;
DROP SEQUENCE IF EXISTS public.learning_materials_id_seq;
DROP TABLE IF EXISTS public.learning_materials;
DROP SEQUENCE IF EXISTS public.jobs_id_seq;
DROP TABLE IF EXISTS public.jobs;
DROP TABLE IF EXISTS public.job_batches;
DROP SEQUENCE IF EXISTS public.grades_id_seq;
DROP TABLE IF EXISTS public.grades;
DROP SEQUENCE IF EXISTS public.failed_jobs_id_seq;
DROP TABLE IF EXISTS public.failed_jobs;
DROP SEQUENCE IF EXISTS public.daily_attendances_id_seq;
DROP TABLE IF EXISTS public.daily_attendances;
DROP SEQUENCE IF EXISTS public.cash_transactions_id_seq;
DROP TABLE IF EXISTS public.cash_transactions;
DROP TABLE IF EXISTS public.cache_locks;
DROP TABLE IF EXISTS public.cache;
DROP SEQUENCE IF EXISTS public.attendances_id_seq;
DROP TABLE IF EXISTS public.attendances;
DROP SEQUENCE IF EXISTS public.articles_id_seq;
DROP TABLE IF EXISTS public.articles;
SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: articles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.articles (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    slug character varying(255) NOT NULL,
    category character varying(100) NOT NULL,
    excerpt text,
    content text NOT NULL,
    cover_image character varying(255),
    gallery_images json,
    author_id bigint,
    author_name character varying(150) DEFAULT 'Ustadz Admin TPQ'::character varying NOT NULL,
    is_published boolean DEFAULT true NOT NULL,
    published_at timestamp(0) without time zone,
    views_count integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: articles_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.articles_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: articles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.articles_id_seq OWNED BY public.articles.id;


--
-- Name: attendances; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.attendances (
    id bigint NOT NULL,
    student_id bigint NOT NULL,
    bulan character varying(255) DEFAULT 'November 2026'::character varying NOT NULL,
    hadir integer DEFAULT 22 NOT NULL,
    sakit integer DEFAULT 1 NOT NULL,
    izin integer DEFAULT 1 NOT NULL,
    alpa integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: attendances_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.attendances_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: attendances_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.attendances_id_seq OWNED BY public.attendances.id;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: cash_transactions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cash_transactions (
    id bigint NOT NULL,
    transaction_code character varying(50) NOT NULL,
    type character varying(20) NOT NULL,
    category character varying(100) NOT NULL,
    amount bigint NOT NULL,
    transaction_date date NOT NULL,
    description text NOT NULL,
    receipt_photo character varying(255),
    pic_name character varying(150),
    recorded_by character varying(150),
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: cash_transactions_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.cash_transactions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: cash_transactions_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.cash_transactions_id_seq OWNED BY public.cash_transactions.id;


--
-- Name: daily_attendances; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.daily_attendances (
    id bigint NOT NULL,
    student_id bigint NOT NULL,
    attendance_date date NOT NULL,
    scanned_at timestamp(0) without time zone NOT NULL,
    status character varying(255) DEFAULT 'hadir'::character varying NOT NULL,
    method character varying(255) DEFAULT 'qr_scan'::character varying NOT NULL,
    notes character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: daily_attendances_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.daily_attendances_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: daily_attendances_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.daily_attendances_id_seq OWNED BY public.daily_attendances.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection character varying(255) NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: grades; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.grades (
    id bigint NOT NULL,
    student_id bigint NOT NULL,
    semester character varying(255) DEFAULT 'Semester Ganjil 2026'::character varying NOT NULL,
    makharijul_huruf integer,
    tajwid integer,
    kelancaran_tartil integer,
    hafalan_surat integer,
    adab_akhlak integer,
    capaian_hafalan character varying(255),
    catatan_ustadz text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    tilawah_membaca integer DEFAULT 85,
    menulis integer DEFAULT 85,
    hafalan integer DEFAULT 88,
    aqidah_akhlak integer DEFAULT 90,
    fiqih integer DEFAULT 85,
    ski integer DEFAULT 85,
    praktek_ibadah integer DEFAULT 88,
    didikan_subuh integer DEFAULT 90,
    is_published boolean DEFAULT false NOT NULL,
    published_at timestamp(0) without time zone,
    kelakuan character varying(255) DEFAULT 'Baik'::character varying,
    kerajinan character varying(255) DEFAULT 'Baik'::character varying,
    kebersihan character varying(255) DEFAULT 'Baik'::character varying,
    wali_kelas character varying(255) DEFAULT 'TRIO NALDO, A.Md.Kom'::character varying
);


--
-- Name: grades_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.grades_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: grades_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.grades_id_seq OWNED BY public.grades.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


--
-- Name: jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: learning_materials; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.learning_materials (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    category character varying(255) NOT NULL,
    level character varying(255) DEFAULT 'Semua'::character varying NOT NULL,
    summary text NOT NULL,
    content text,
    media_type character varying(255) DEFAULT 'article'::character varying NOT NULL,
    file_path character varying(255),
    external_url character varying(255),
    badge_icon character varying(255) DEFAULT 'bx-book-open'::character varying NOT NULL,
    color_theme character varying(255) DEFAULT 'emerald'::character varying NOT NULL,
    views_count integer DEFAULT 0 NOT NULL,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    price integer DEFAULT 0 NOT NULL,
    promo_price integer,
    is_for_sale boolean DEFAULT false NOT NULL,
    is_free_for_santri boolean DEFAULT true NOT NULL,
    cover_image character varying(255),
    total_pages integer,
    download_count integer DEFAULT 0 NOT NULL
);


--
-- Name: learning_materials_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.learning_materials_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: learning_materials_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.learning_materials_id_seq OWNED BY public.learning_materials.id;


--
-- Name: material_orders; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.material_orders (
    id bigint NOT NULL,
    order_code character varying(30) NOT NULL,
    learning_material_id bigint NOT NULL,
    buyer_name character varying(255) NOT NULL,
    buyer_phone character varying(30) NOT NULL,
    buyer_email character varying(255),
    amount integer DEFAULT 0 NOT NULL,
    payment_status character varying(20) DEFAULT 'pending'::character varying NOT NULL,
    access_token character varying(64) NOT NULL,
    proof_payment character varying(255),
    notes text,
    paid_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: material_orders_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.material_orders_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: material_orders_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.material_orders_id_seq OWNED BY public.material_orders.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: projects; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.projects (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    description text NOT NULL,
    image character varying(255),
    url character varying(255),
    github character varying(255),
    technologies json,
    featured boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: projects_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.projects_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: projects_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.projects_id_seq OWNED BY public.projects.id;


--
-- Name: quiz_questions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.quiz_questions (
    id bigint NOT NULL,
    quiz_id bigint NOT NULL,
    question text NOT NULL,
    arabic_text text,
    explanation text,
    option_a character varying(255) NOT NULL,
    option_b character varying(255) NOT NULL,
    option_c character varying(255) NOT NULL,
    option_d character varying(255),
    correct_answer character varying(2) NOT NULL,
    points integer DEFAULT 25 NOT NULL,
    order_num integer DEFAULT 1 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: quiz_questions_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.quiz_questions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: quiz_questions_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.quiz_questions_id_seq OWNED BY public.quiz_questions.id;


--
-- Name: quizzes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.quizzes (
    id bigint NOT NULL,
    learning_material_id bigint,
    title character varying(255) NOT NULL,
    description text,
    level character varying(255) DEFAULT 'Semua'::character varying NOT NULL,
    reward_stars integer DEFAULT 3 NOT NULL,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: quizzes_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.quizzes_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: quizzes_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.quizzes_id_seq OWNED BY public.quizzes.id;


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


--
-- Name: spp_payments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.spp_payments (
    id bigint NOT NULL,
    student_id bigint NOT NULL,
    invoice_number character varying(50) NOT NULL,
    month smallint NOT NULL,
    year smallint NOT NULL,
    amount integer DEFAULT 15000 NOT NULL,
    status character varying(20) DEFAULT 'Lunas'::character varying NOT NULL,
    payment_date date,
    payment_method character varying(30) DEFAULT 'Tunai'::character varying NOT NULL,
    receiver_name character varying(100),
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: spp_payments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.spp_payments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: spp_payments_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.spp_payments_id_seq OWNED BY public.spp_payments.id;


--
-- Name: student_quiz_attempts; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.student_quiz_attempts (
    id bigint NOT NULL,
    student_id bigint NOT NULL,
    quiz_id bigint NOT NULL,
    score integer DEFAULT 0 NOT NULL,
    stars_earned smallint DEFAULT '0'::smallint NOT NULL,
    correct_answers integer DEFAULT 0 NOT NULL,
    total_questions integer DEFAULT 0 NOT NULL,
    completed_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: student_quiz_attempts_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.student_quiz_attempts_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: student_quiz_attempts_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.student_quiz_attempts_id_seq OWNED BY public.student_quiz_attempts.id;


--
-- Name: students; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.students (
    id bigint NOT NULL,
    nis character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    gender character varying(255) NOT NULL,
    birthdate date,
    join_date date,
    level character varying(255) DEFAULT 'TPA'::character varying NOT NULL,
    class character varying(255),
    guardian_name character varying(255),
    phone character varying(255),
    address text,
    status character varying(255) DEFAULT 'Aktif'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    photo character varying(255)
);


--
-- Name: students_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.students_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: students_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.students_id_seq OWNED BY public.students.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    role character varying(255) DEFAULT 'santri'::character varying NOT NULL,
    student_id bigint,
    avatar character varying(255)
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: articles id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.articles ALTER COLUMN id SET DEFAULT nextval('public.articles_id_seq'::regclass);


--
-- Name: attendances id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.attendances ALTER COLUMN id SET DEFAULT nextval('public.attendances_id_seq'::regclass);


--
-- Name: cash_transactions id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cash_transactions ALTER COLUMN id SET DEFAULT nextval('public.cash_transactions_id_seq'::regclass);


--
-- Name: daily_attendances id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.daily_attendances ALTER COLUMN id SET DEFAULT nextval('public.daily_attendances_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: grades id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.grades ALTER COLUMN id SET DEFAULT nextval('public.grades_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: learning_materials id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.learning_materials ALTER COLUMN id SET DEFAULT nextval('public.learning_materials_id_seq'::regclass);


--
-- Name: material_orders id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.material_orders ALTER COLUMN id SET DEFAULT nextval('public.material_orders_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: projects id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.projects ALTER COLUMN id SET DEFAULT nextval('public.projects_id_seq'::regclass);


--
-- Name: quiz_questions id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.quiz_questions ALTER COLUMN id SET DEFAULT nextval('public.quiz_questions_id_seq'::regclass);


--
-- Name: quizzes id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.quizzes ALTER COLUMN id SET DEFAULT nextval('public.quizzes_id_seq'::regclass);


--
-- Name: spp_payments id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.spp_payments ALTER COLUMN id SET DEFAULT nextval('public.spp_payments_id_seq'::regclass);


--
-- Name: student_quiz_attempts id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.student_quiz_attempts ALTER COLUMN id SET DEFAULT nextval('public.student_quiz_attempts_id_seq'::regclass);


--
-- Name: students id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.students ALTER COLUMN id SET DEFAULT nextval('public.students_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Data for Name: articles; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.articles (id, title, slug, category, excerpt, content, cover_image, gallery_images, author_id, author_name, is_published, published_at, views_count, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: attendances; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.attendances (id, student_id, bulan, hadir, sakit, izin, alpa, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: cash_transactions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cash_transactions (id, transaction_code, type, category, amount, transaction_date, description, receipt_photo, pic_name, recorded_by, notes, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: daily_attendances; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.daily_attendances (id, student_id, attendance_date, scanned_at, status, method, notes, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: grades; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.grades (id, student_id, semester, makharijul_huruf, tajwid, kelancaran_tartil, hafalan_surat, adab_akhlak, capaian_hafalan, catatan_ustadz, created_at, updated_at, tilawah_membaca, menulis, hafalan, aqidah_akhlak, fiqih, ski, praktek_ibadah, didikan_subuh, is_published, published_at, kelakuan, kerajinan, kebersihan, wali_kelas) FROM stdin;
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: learning_materials; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.learning_materials (id, title, category, level, summary, content, media_type, file_path, external_url, badge_icon, color_theme, views_count, is_active, created_at, updated_at, price, promo_price, is_for_sale, is_free_for_santri, cover_image, total_pages, download_count) FROM stdin;
\.


--
-- Data for Name: material_orders; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.material_orders (id, order_code, learning_material_id, buyer_name, buyer_phone, buyer_email, amount, payment_status, access_token, proof_payment, notes, paid_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2025_07_09_000001_create_projects_table	1
5	2026_08_03_000000_create_students_table	1
6	2026_10_21_000001_add_role_and_student_id_to_users_table	1
7	2026_10_21_000002_create_grades_and_attendances_tables	1
8	2026_10_22_000001_add_photo_to_students_table	1
9	2026_10_22_000002_create_learning_materials_and_quizzes_tables	1
10	2026_10_22_000003_add_tpa_subjects_to_grades_table	1
11	2026_10_22_000004_add_publication_and_behavior_to_grades_table	1
12	2026_10_22_050053_create_daily_attendances_table	1
13	2026_10_22_145615_create_spp_payments_table	1
14	2026_10_22_153255_create_cash_transactions_table	1
15	2026_10_22_162500_add_avatar_to_users_table	1
16	2026_10_23_095413_make_capaian_hafalan_nullable_in_grades_table	1
17	2026_10_23_113329_add_performance_indexes_to_core_tables	1
18	2026_10_23_150000_create_articles_table	1
19	2026_11_30_160000_add_commercial_fields_and_orders_to_learning_materials	1
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: projects; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.projects (id, title, description, image, url, github, technologies, featured, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: quiz_questions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.quiz_questions (id, quiz_id, question, arabic_text, explanation, option_a, option_b, option_c, option_d, correct_answer, points, order_num, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: quizzes; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.quizzes (id, learning_material_id, title, description, level, reward_stars, is_active, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
\.


--
-- Data for Name: spp_payments; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.spp_payments (id, student_id, invoice_number, month, year, amount, status, payment_date, payment_method, receiver_name, notes, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: student_quiz_attempts; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.student_quiz_attempts (id, student_id, quiz_id, score, stars_earned, correct_answers, total_questions, completed_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: students; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.students (id, nis, name, gender, birthdate, join_date, level, class, guardian_name, phone, address, status, created_at, updated_at, photo) FROM stdin;
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role, student_id, avatar) FROM stdin;
\.


--
-- Name: articles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.articles_id_seq', 1, false);


--
-- Name: attendances_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.attendances_id_seq', 2, true);


--
-- Name: cash_transactions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.cash_transactions_id_seq', 1, false);


--
-- Name: daily_attendances_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.daily_attendances_id_seq', 1, false);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: grades_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.grades_id_seq', 2, true);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: learning_materials_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.learning_materials_id_seq', 1, false);


--
-- Name: material_orders_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.material_orders_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 19, true);


--
-- Name: projects_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.projects_id_seq', 1, false);


--
-- Name: quiz_questions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.quiz_questions_id_seq', 1, false);


--
-- Name: quizzes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.quizzes_id_seq', 1, false);


--
-- Name: spp_payments_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.spp_payments_id_seq', 1, false);


--
-- Name: student_quiz_attempts_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.student_quiz_attempts_id_seq', 1, false);


--
-- Name: students_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.students_id_seq', 2, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_seq', 2, true);


--
-- Name: articles articles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.articles
    ADD CONSTRAINT articles_pkey PRIMARY KEY (id);


--
-- Name: articles articles_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.articles
    ADD CONSTRAINT articles_slug_unique UNIQUE (slug);


--
-- Name: attendances attendances_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.attendances
    ADD CONSTRAINT attendances_pkey PRIMARY KEY (id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: cash_transactions cash_transactions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cash_transactions
    ADD CONSTRAINT cash_transactions_pkey PRIMARY KEY (id);


--
-- Name: cash_transactions cash_transactions_transaction_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cash_transactions
    ADD CONSTRAINT cash_transactions_transaction_code_unique UNIQUE (transaction_code);


--
-- Name: daily_attendances daily_attendances_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.daily_attendances
    ADD CONSTRAINT daily_attendances_pkey PRIMARY KEY (id);


--
-- Name: daily_attendances daily_attendances_student_id_attendance_date_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.daily_attendances
    ADD CONSTRAINT daily_attendances_student_id_attendance_date_unique UNIQUE (student_id, attendance_date);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: grades grades_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.grades
    ADD CONSTRAINT grades_pkey PRIMARY KEY (id);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: learning_materials learning_materials_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.learning_materials
    ADD CONSTRAINT learning_materials_pkey PRIMARY KEY (id);


--
-- Name: material_orders material_orders_access_token_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.material_orders
    ADD CONSTRAINT material_orders_access_token_unique UNIQUE (access_token);


--
-- Name: material_orders material_orders_order_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.material_orders
    ADD CONSTRAINT material_orders_order_code_unique UNIQUE (order_code);


--
-- Name: material_orders material_orders_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.material_orders
    ADD CONSTRAINT material_orders_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: projects projects_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.projects
    ADD CONSTRAINT projects_pkey PRIMARY KEY (id);


--
-- Name: quiz_questions quiz_questions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.quiz_questions
    ADD CONSTRAINT quiz_questions_pkey PRIMARY KEY (id);


--
-- Name: quizzes quizzes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.quizzes
    ADD CONSTRAINT quizzes_pkey PRIMARY KEY (id);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: spp_payments spp_payments_invoice_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.spp_payments
    ADD CONSTRAINT spp_payments_invoice_number_unique UNIQUE (invoice_number);


--
-- Name: spp_payments spp_payments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.spp_payments
    ADD CONSTRAINT spp_payments_pkey PRIMARY KEY (id);


--
-- Name: spp_payments spp_payments_student_id_month_year_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.spp_payments
    ADD CONSTRAINT spp_payments_student_id_month_year_unique UNIQUE (student_id, month, year);


--
-- Name: student_quiz_attempts student_quiz_attempts_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.student_quiz_attempts
    ADD CONSTRAINT student_quiz_attempts_pkey PRIMARY KEY (id);


--
-- Name: students students_nis_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.students
    ADD CONSTRAINT students_nis_unique UNIQUE (nis);


--
-- Name: students students_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.students
    ADD CONSTRAINT students_pkey PRIMARY KEY (id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: articles_category_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX articles_category_index ON public.articles USING btree (category);


--
-- Name: articles_is_published_published_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX articles_is_published_published_at_index ON public.articles USING btree (is_published, published_at);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: cash_transactions_transaction_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cash_transactions_transaction_date_index ON public.cash_transactions USING btree (transaction_date);


--
-- Name: cash_transactions_type_transaction_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cash_transactions_type_transaction_date_index ON public.cash_transactions USING btree (type, transaction_date);


--
-- Name: cash_type_category_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cash_type_category_idx ON public.cash_transactions USING btree (type, category);


--
-- Name: daily_attendances_attendance_date_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX daily_attendances_attendance_date_status_index ON public.daily_attendances USING btree (attendance_date, status);


--
-- Name: failed_jobs_connection_queue_failed_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX failed_jobs_connection_queue_failed_at_index ON public.failed_jobs USING btree (connection, queue, failed_at);


--
-- Name: grades_student_published_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX grades_student_published_idx ON public.grades USING btree (student_id, is_published);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: material_orders_payment_status_access_token_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX material_orders_payment_status_access_token_index ON public.material_orders USING btree (payment_status, access_token);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: spp_payment_date_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX spp_payment_date_idx ON public.spp_payments USING btree (payment_date);


--
-- Name: spp_payments_year_month_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX spp_payments_year_month_index ON public.spp_payments USING btree (year, month);


--
-- Name: spp_status_year_month_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX spp_status_year_month_idx ON public.spp_payments USING btree (status, year, month);


--
-- Name: students_name_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX students_name_idx ON public.students USING btree (name);


--
-- Name: students_status_level_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX students_status_level_idx ON public.students USING btree (status, level);


--
-- Name: articles articles_author_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.articles
    ADD CONSTRAINT articles_author_id_foreign FOREIGN KEY (author_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: attendances attendances_student_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.attendances
    ADD CONSTRAINT attendances_student_id_foreign FOREIGN KEY (student_id) REFERENCES public.students(id) ON DELETE CASCADE;


--
-- Name: daily_attendances daily_attendances_student_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.daily_attendances
    ADD CONSTRAINT daily_attendances_student_id_foreign FOREIGN KEY (student_id) REFERENCES public.students(id) ON DELETE CASCADE;


--
-- Name: grades grades_student_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.grades
    ADD CONSTRAINT grades_student_id_foreign FOREIGN KEY (student_id) REFERENCES public.students(id) ON DELETE CASCADE;


--
-- Name: material_orders material_orders_learning_material_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.material_orders
    ADD CONSTRAINT material_orders_learning_material_id_foreign FOREIGN KEY (learning_material_id) REFERENCES public.learning_materials(id) ON DELETE CASCADE;


--
-- Name: quiz_questions quiz_questions_quiz_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.quiz_questions
    ADD CONSTRAINT quiz_questions_quiz_id_foreign FOREIGN KEY (quiz_id) REFERENCES public.quizzes(id) ON DELETE CASCADE;


--
-- Name: quizzes quizzes_learning_material_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.quizzes
    ADD CONSTRAINT quizzes_learning_material_id_foreign FOREIGN KEY (learning_material_id) REFERENCES public.learning_materials(id) ON DELETE CASCADE;


--
-- Name: spp_payments spp_payments_student_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.spp_payments
    ADD CONSTRAINT spp_payments_student_id_foreign FOREIGN KEY (student_id) REFERENCES public.students(id) ON DELETE CASCADE;


--
-- Name: student_quiz_attempts student_quiz_attempts_quiz_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.student_quiz_attempts
    ADD CONSTRAINT student_quiz_attempts_quiz_id_foreign FOREIGN KEY (quiz_id) REFERENCES public.quizzes(id) ON DELETE CASCADE;


--
-- Name: student_quiz_attempts student_quiz_attempts_student_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.student_quiz_attempts
    ADD CONSTRAINT student_quiz_attempts_student_id_foreign FOREIGN KEY (student_id) REFERENCES public.students(id) ON DELETE CASCADE;


--
-- Name: users users_student_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_student_id_foreign FOREIGN KEY (student_id) REFERENCES public.students(id) ON DELETE SET NULL;


--
-- PostgreSQL database dump complete
--

