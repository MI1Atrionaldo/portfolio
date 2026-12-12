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
    bulan character varying(255) DEFAULT 'October 2026'::character varying NOT NULL,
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
1	Kilas Balik Sejarah Berdirinya TPQ Mushalla Al-Muttaqin: Meniti Langkah Membina Generasi Qur'ani	sejarah-berdirinya-tpq-mushalla-al-muttaqin	Sejarah & Profil	Berawal dari halaqah kecil di teras Mushalla Al-Muttaqin dengan segelintir santri, kini berkembang menjadi lembaga pendidikan Al-Qur'an terpadu dengan metode tartil modern.	Bismillahirrohmanirrohim.\n\nPendidikan Al-Qur'an sejak usia dini adalah pondasi terpenting dalam pembentukan akhlak anak kaum muslimin. TPQ Mushalla Al-Muttaqin berawal dari keprihatinan para tokoh masyarakat dan pengurus mushalla terhadap pentingnya wadah belajar membaca Al-Qur'an yang terstruktur, menyenangkan, dan berkesinambungan bagi putra-putri lingkungan sekitar.\n\nPada awalnya, kegiatan mengaji hanya diadakan secara sederhana setiap ba'da Maghrib di selasar mushalla, di mana beberapa anak diajarkan membaca Iqro dan melafalkan doa-doa harian oleh para ustadz secara sukarela. Dengan berjalannya waktu dan tingginya antusiasme para orang tua wali santri, dibentuklah struktur kepengurusan resmi Taman Pendidikan Al-Qur'an (TPQ) yang mengadopsi standar Badan Koordinasi TPQ (BKS).\n\nKini, TPQ Mushalla Al-Muttaqin membina puluhan santri dari tingkatan TPA (Iqro dasar), Tahsin (pemantapan tajwid dan makharijul huruf), hingga program unggulan Tahfidz Juz 'Amma (Juz 30). Dilengkapi dengan sistem presensi QR Code dan portal nilai rapor digital, kami bertekad terus melahirkan generasi pecinta Al-Qur'an yang cerdas, tawadhu', dan berakhlak mulia.	\N	\N	1	Trio Naldo	t	2026-11-27 16:21:44	142	2026-12-12 16:21:44	2026-12-12 16:21:44
2	Semarak Rihlah & Didikan Subuh Berjamaah Santri TPQ: Mengasah Kemandirian dan Adab	semarak-rihlah-dan-didikan-subuh-berjamaah-santri	Kegiatan TPQ	Keseruan kegiatan outdoor learning dan didikan subuh ceria santri TPQ Mushalla Al-Muttaqin yang melatih adab berjamaah, hafalan ayat, dan kebersamaan antar santri.	Alhamdulillah, pada akhir pekan lalu TPQ Mushalla Al-Muttaqin menyelenggarakan kegiatan Didikan Subuh Gabungan yang dilanjutkan dengan agenda Rihlah Tadabbur Alam santri.\n\nKegiatan diawali dengan Shalat Subuh berjamaah di mushalla, pembacaan zikir pagi bersama, serta penampilan kultum singkat oleh perwakilan santri kelas Tahsin. Acara ini bertujuan melatih rasa percaya diri anak-anak untuk berani berbicara di depan umum dan mempraktikkan ilmu keislaman yang dipelajari di kelas.\n\nSetelah sarapan bersama dengan menu sehat yang disiapkan oleh para wali santri, anak-anak diajak mengikuti kuis sambung ayat interaktif dan aneka permainan edukatif di halaman mushalla. Suasana penuh tawa dan kehangatan terlihat jelas di raut wajah para santri cilik kita.\n\nSemoga kegiatan positif semacam ini terus memupuk rasa cinta santri kepada rumah Allah dan menguatkan ikatan ukhuwah islamiyah di antara mereka sejak belia.	\N	\N	1	Trio Naldo	t	2026-12-05 16:21:44	98	2026-12-12 16:21:44	2026-12-12 16:21:44
3	Alhamdulillah! 14 Santri Berhasil Lulus Tasmi' Tahfidz Juz 30 pada Ujian Evaluasi Berkala	alhamdulillah-14-santri-lulus-tasmi-tahfidz-juz-30	Prestasi Santri	Rasa syukur dan haru menyelimuti acara wisuda tasmi' sekali duduk santri kelas Tahfidz TPQ Mushalla Al-Muttaqin disaksikan langsung para ustadz dan orang tua.	Segala puji bagi Allah Subhanahu wa Ta'ala. Sebanyak 14 santri program unggulan Tahfidz TPQ Mushalla Al-Muttaqin berhasil menuntaskan ujian Tasmi' Juz 30 (Juz 'Amma) sekali duduk dengan predikat Mumtaz (Sangat Baik).\n\nUjian tasmi' ini dilaksanakan dengan menyimak kelancaran tartil, kesempurnaan makharijul huruf, serta ketepatan kaidah ilmu tajwid dari surat An-Naba' hingga surat An-Nas. Para penguji yang terdiri dari dewan ustadz memberikan apresiasi tinggi atas perjuangan santri yang gigih muraja'ah baik di rumah maupun di mushalla.\n\nAir mata haru para orang tua tidak terbendung saat prosesi pemasangan mahkota simbolis dan doa bersama dipanjatkan. Semoga hafalan yang telah terpatri di dada menjadi syafaat dan pelindung di yaumil akhir, serta menjadi pemacu semangat bagi adik-adik santri lainnya untuk turut mencintai kalamullah.	\N	\N	1	Trio Naldo	t	2026-12-09 16:21:44	215	2026-12-12 16:21:44	2026-12-12 16:21:44
4	Membiasakan Senyum, Salam, dan Adab Memuliakan Mushaf Al-Qur'an Sejak Dini	adab-memuliakan-mushaf-al-quran-sejak-dini	Kisah & Hikmah	Pentingnya mengiringi kepandaian membaca huruf hijaiyah dengan adab luhur: cara memegang Al-Qur'an, bersuci, dan sopan santun kepada orang tua serta guru.	Imam Malik rahimahullah pernah berpesan kepada seorang pemuda: 'Pelajarilah adab sebelum engkau mempelajari ilmu.' Nasihat agung inilah yang senantiasa menjadi ruh pembelajaran di TPQ Mushalla Al-Muttaqin.\n\nDi TPQ, sebelum santri membuka jilid Iqro atau mushaf Al-Qur'an, para ustadz dan ustadzah selalu mengingatkan tentang pentingnya keadaan suci (berwudhu), meletakkan mushaf di tempat yang tinggi (tidak diletakkan di lantai), serta membacanya dengan tartil dan penuh kekhusyukan.\n\nTidak hanya adab terhadap Al-Qur'an, santri juga dibiasakan mengucap salam saat masuk mushalla, mencium tangan guru, serta saling menghormati antar teman. Dengan adab yang tertanam kokoh, ilmu Al-Qur'an yang mereka peroleh insya Allah akan membawa keberkahan dan memancarkan cahaya akhlakul karimah dalam kehidupan sehari-hari.	\N	\N	1	Trio Naldo	t	2026-12-11 16:21:44	74	2026-12-12 16:21:44	2026-12-12 16:21:44
\.


--
-- Data for Name: attendances; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.attendances (id, student_id, bulan, hadir, sakit, izin, alpa, created_at, updated_at) FROM stdin;
1	4	Oktober 2026	24	0	1	0	2026-10-21 09:34:02	2026-10-21 09:34:02
2	5	Oktober 2026	20	0	1	0	2026-10-21 09:34:02	2026-10-21 09:34:02
3	6	Oktober 2026	21	1	1	0	2026-10-21 09:34:02	2026-10-21 09:34:02
4	7	Oktober 2026	20	0	1	0	2026-10-21 09:34:02	2026-10-21 09:34:02
5	8	Oktober 2026	20	2	1	0	2026-10-21 09:34:02	2026-10-21 09:34:02
6	9	Oktober 2026	21	0	1	0	2026-10-21 09:34:02	2026-10-21 09:34:02
7	10	Oktober 2026	21	2	1	0	2026-10-21 09:34:02	2026-10-21 09:34:02
8	11	Oktober 2026	23	2	1	0	2026-10-21 09:34:02	2026-10-21 09:34:02
9	12	Oktober 2026	21	0	0	0	2026-10-21 09:34:02	2026-10-21 09:34:02
10	13	Oktober 2026	23	2	0	0	2026-10-21 09:34:02	2026-10-21 09:34:02
11	14	Oktober 2026	21	0	1	0	2026-10-21 09:34:02	2026-10-21 09:34:02
12	15	Oktober 2026	22	1	1	0	2026-10-21 09:34:02	2026-10-21 09:34:02
13	16	Oktober 2026	21	1	0	0	2026-10-21 09:34:02	2026-10-21 09:34:02
14	17	Oktober 2026	24	1	1	0	2026-10-21 09:34:02	2026-10-21 09:34:02
16	19	Oktober 2026	23	0	1	0	2026-10-21 09:34:02	2026-10-21 09:34:02
17	20	Oktober 2026	23	1	0	0	2026-10-21 09:34:02	2026-10-21 09:34:02
15	18	Oktober 2026	23	1	1	0	2026-10-21 09:34:02	2026-10-21 09:42:26
18	21	October 2026	1	0	0	0	2026-10-21 09:47:14	2026-10-21 09:47:14
19	22	October 2026	1	0	0	0	2026-10-21 09:47:47	2026-10-21 09:47:47
20	23	October 2026	1	0	0	0	2026-10-22 02:03:09	2026-10-22 02:03:09
26	5	October 2026	1	0	0	0	2026-10-22 05:10:41	2026-10-22 05:10:41
27	8	October 2026	1	0	0	0	2026-10-22 05:20:52	2026-10-22 05:20:52
28	6	October 2026	1	0	0	0	2026-10-22 05:21:48	2026-10-22 05:21:48
29	7	October 2026	1	0	0	0	2026-10-22 05:21:52	2026-10-22 05:21:52
30	9	October 2026	1	0	0	0	2026-10-22 05:22:02	2026-10-22 05:22:02
31	10	October 2026	1	0	0	0	2026-10-22 12:40:55	2026-10-22 12:40:55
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
1	KAS-IN-202610-CF62	masuk	Saldo Awal Kas	300000	2026-10-22	Saldo Awal	\N	-	Ustadz Admin TPQ	\N	2026-10-22 16:16:33	2026-10-22 16:16:33
\.


--
-- Data for Name: daily_attendances; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.daily_attendances (id, student_id, attendance_date, scanned_at, status, method, notes, created_at, updated_at) FROM stdin;
1	5	2026-10-22	2026-10-22 12:10:41	hadir	qr_scan	\N	2026-10-22 05:10:41	2026-10-22 12:39:48
2	8	2026-10-22	2026-10-22 12:20:52	hadir	manual	\N	2026-10-22 05:20:52	2026-10-22 12:39:48
3	6	2026-10-22	2026-10-22 12:21:48	hadir	manual	\N	2026-10-22 05:21:48	2026-10-22 12:39:48
4	7	2026-10-22	2026-10-22 12:21:52	hadir	manual	\N	2026-10-22 05:21:52	2026-10-22 12:39:48
5	9	2026-10-22	2026-10-22 12:22:02	hadir	manual	\N	2026-10-22 05:22:02	2026-10-22 12:39:48
6	10	2026-10-22	2026-10-22 12:40:55	hadir	manual	\N	2026-10-22 12:40:55	2026-10-22 12:40:55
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
2	5	Semester Ganjil 2026/2027	83	89	87	98	91	Juz 30 Selesai	Prestasi santri sangat istimewa!	2026-10-21 09:34:02	2026-10-22 04:28:18	95	90	92	96	88	90	94	95	t	2026-10-22 04:28:18	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
3	6	Semester Ganjil 2026/2027	85	90	91	92	90	Surat Ad-Dhuha s/d An-Nas & Kaidah Mad	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	82	84	98	95	83	91	93	92	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
4	7	Semester Ganjil 2026/2027	90	94	85	97	98	Juz 30 (Surat An-Naba s/d Al-Infitar mutqin)	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	95	94	91	97	92	83	86	94	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
5	8	Semester Ganjil 2026/2027	88	91	93	90	92	Iqro Jilid 4 & Surat Al-Fatihah, An-Nas	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	93	87	97	90	90	88	96	88	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
6	9	Semester Ganjil 2026/2027	87	94	87	88	97	Juz 30 (Surat An-Naba s/d Al-Infitar mutqin)	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	87	83	97	91	87	89	91	87	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
8	11	Semester Ganjil 2026/2027	83	83	90	95	96	Juz 30 (Surat An-Naba s/d Al-Infitar mutqin)	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	91	92	94	94	89	86	89	85	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
9	12	Semester Ganjil 2026/2027	89	85	86	90	92	Iqro Jilid 4 & Surat Al-Fatihah, An-Nas	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	83	81	89	95	92	87	92	98	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
10	13	Semester Ganjil 2026/2027	82	92	88	94	94	Juz 30 (Surat An-Naba s/d Al-Infitar mutqin)	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	87	83	94	88	88	89	96	92	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
11	14	Semester Ganjil 2026/2027	83	87	85	91	96	Iqro Jilid 4 & Surat Al-Fatihah, An-Nas	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	90	84	86	95	82	84	86	98	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
12	15	Semester Ganjil 2026/2027	91	85	95	92	94	Surat Ad-Dhuha s/d An-Nas & Kaidah Mad	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	93	84	86	91	84	89	85	91	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
13	16	Semester Ganjil 2026/2027	82	83	93	88	98	Juz 30 (Surat An-Naba s/d Al-Infitar mutqin)	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	92	86	96	98	86	85	91	89	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
14	17	Semester Ganjil 2026/2027	95	82	89	88	94	Iqro Jilid 4 & Surat Al-Fatihah, An-Nas	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	85	94	97	94	87	85	88	98	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
15	18	Semester Ganjil 2026/2027	89	88	94	86	92	Surat Ad-Dhuha s/d An-Nas & Kaidah Mad	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	93	83	95	94	86	84	92	89	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
16	19	Semester Ganjil 2026/2027	90	90	86	94	93	Juz 30 (Surat An-Naba s/d Al-Infitar mutqin)	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	91	86	89	97	83	89	88	86	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
17	20	Semester Ganjil 2026/2027	93	83	95	89	95	Iqro Jilid 4 & Surat Al-Fatihah, An-Nas	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	85	82	91	95	91	90	86	88	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
18	21	Semester Ganjil 2026/2027	95	88	85	88	96	Juz 30 (Surat An-Naba s/d Al-Infitar mutqin)	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:47:14	2026-10-22 04:10:40	83	86	85	97	88	90	86	90	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
19	22	Semester Ganjil 2026/2027	88	85	86	90	98	Juz 30 (Surat An-Naba s/d Al-Infitar mutqin)	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:47:47	2026-10-22 04:10:40	84	84	88	96	94	91	94	91	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
1	4	Semester Ganjil 2026/2027	90	89	85	91	91	Juz 30 (Surat An-Naba s/d Al-Infitar mutqin)	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	82	93	86	98	85	82	90	85	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
20	23	Semester Ganjil 2026/2027	85	92	88	97	91	Iqro Jilid 4 & Surat Al-Fatihah, An-Nas	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-22 02:03:09	2026-10-22 05:18:45	60	60	60	60	60	60	60	60	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
7	10	Semester Ganjil 2026/2027	91	88	88	97	92	Surat Ad-Dhuha s/d An-Nas & Kaidah Mad	Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.	2026-10-21 09:34:02	2026-10-22 04:10:40	85	92	86	89	92	88	93	85	f	\N	Baik	Baik	Baik	TRIO NALDO, A.Md.Kom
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
1	Mengenal 28 Huruf Hijaiyah & Cara Pengucapannya yang Benar	Tahsin/Tajwid	TPA	Belajar mengenal bentuk huruf hijaiyah mulai dari Alif sampai Ya serta tempat keluarnya bunyi huruf (makharijul huruf) secara ceria dan mudah diingat anak-anak.	Assalamu'alaikum adik-adik santri yang sholeh dan sholehah! ✨\n\nAl-Qur'an diturunkan dalam bahasa Arab yang mulia. Agar kita fasih membaca firman Allah SWT, langkah pertama yang paling utama adalah mengenal 28 huruf hijaiyah:\n\nا ب ت ث ج ح خ د ذ ر ز س ش ص ض ط ظ ع غ ف ق ك ل م ن هـ و ي\n\nSetiap huruf memiliki tempat keluar bunyi yang disebut **Makharijul Huruf**, seperti:\n1. **Al-Jauf (Rongga Mulut & Tenggorokan):** Huruf mad (panjang) seperti Alif, Wawu, Ya.\n2. **Al-Halq (Tenggorokan):** Huruf hamzah (ء), ha (هـ), 'ain (ع), ha (ح), ghoin (غ), kho (خ).\n3. **Al-Lisan (Lidah):** Huruf qof (ق), kaf (ك), jim (ج), syin (ش), dan lainnya.\n4. **Asy-Syafatain (Dua Bibir):** Huruf ba (ب), mim (م), wawu (و), fa (ف).\n\nYuk hafalkan bersama Ustadz dan Ustadzah di kelas halaqah TPQ Mushalla Al-Muttaqin!	article	\N	https://www.youtube.com/watch?v=kYV3Vl6n0qI	bx-font-family	emerald	45	t	2026-10-22 03:36:20	2026-10-22 03:36:20	0	\N	f	t	\N	\N	0
2	Panduan Tajwid Cilik: Mengenal 4 Hukum Nun Mati & Tanwin	Tahsin/Tajwid	Tahsin	Memahami hukum bacaan Idzhar, Idgham, Iqlab, dan Ikhfa ketika bertemu huruf-huruf hijaiyah dengan contoh bacaan yang jelas dan merdu.	Tahukah adik-adik? Ilmu Tajwid adalah ilmu yang mempelajari tata cara membaca Al-Qur'an dengan benar, tartil, dan indah sebagaimana dicontohkan Rasulullah SAW.\n\nSalah satu hukum dasar terpenting adalah **Hukum Nun Sukun (نْ) atau Tanwin (ً ٍ ٌ)** yang terbagi menjadi 4 hukum:\n\n1. **Idzhar Halqi (Jelas & Terang):**\nBila Nun Mati/Tanwin bertemu 6 huruf tenggorokan: ء هـ ع ح غ خ. Dibaca jelas tanpa mendengung.\n\n2. **Idgham (Melebur/Memasukkan):**\nTerbagi dua: Idgham Bighunnah (dengung: ي ن م و) dan Idgham Bilaghunnah (tanpa dengung: ل ر).\n\n3. **Iqlab (Mengganti):**\nBila bertemu huruf Ba (ب), bunyi Nun/Tanwin berubah menjadi bunyi Mim samar (م) disertai dengung.\n\n4. **Ikhfa Haqiqi (Menyamarkan):**\nBila bertemu 15 huruf sisa (seperti ت ث ج د ذ ز س ش ص ض ط ظ ف ق ك). Dibaca samar dengan dengung yang indah.\n\nMari kita latih bacaan ayat kita setiap hari!	article	\N	https://www.youtube.com/watch?v=kYV3Vl6n0qI	bx-microphone	sky	64	t	2026-10-22 03:36:20	2026-10-22 04:46:56	0	\N	f	t	\N	\N	0
5	Kisah Lahir nya Nabi Muhammad SAW	Kisah Islami	Semua	Penjelasan tentang Kisah Lahir Nabi Muhammad SAW	Nabi Muhammad SAW lahir pada hari Senin, 12 Rabiul Awal Tahun Gajah (bertepatan dengan tahun 570–571 Masehi) di Mekkah.\r\n\r\nRingkasan Kelahiran Nabi Muhammad SAW:\r\n\r\n• Waktu dan Tempat Lahir: Lahir pada hari Senin, 12 Rabiul Awal di rumah Abu Thalib, Mekkah Al-Mukarramah.\r\n• Tahun Gajah: Dinamakan Tahun Gajah karena pada tahun tersebut terjadi peristiwa gagalnya pasukan gajah pimpinan Raja Abrahah yang ingin menghancurkan Ka'bah, dihancurkan oleh burung Ababil.\r\n• Orang Tua:\r\n\t• Ayah: Abdullah bin Abdul Muthalib (meninggal dunia saat Nabi masih dalam kandungan ibunya yang berusia sekitar 2 bulan).\r\n\t• Ibu: Aminah binti Wahab.\r\n• Keluarga dan Suku: Berasal dari suku Quraisy, dari garis keturunan Bani Hasyim yang sangat dihormati di Mekkah.\r\n• Pengasuh Masa Kecil:\r\n\t• Setelah lahir, beliau dirawat oleh kakeknya, Abdul Muthalib.\r\n\t• Disusui oleh ibu susu Halimah Sa'diyah (serta Suwaibah).\r\n• Menjadi Yatim: Beliau lahir dalam keadaan yatim, kemudian ibunya (Sayyidah Aminah) wafat saat beliau berusia 6 tahun, lalu diasuh oleh kakeknya dan kemudian pamannya, Abu Thalib.	video_link	\N	https://www.youtube.com/watch?v=j5AwiRHX5BE&pp=ygUfa2lzYWggbmFiaSBtdWhhbW1hZCBzYXcgc2luZ2thdA%3D%3D	bxs-book-heart	emerald	4	t	2026-10-22 03:55:20	2026-10-22 15:48:36	0	\N	f	t	\N	\N	0
3	Adab Mulia Santri Sholeh: Sebelum & Sesudah Mengaji Al-Qur'an	Adab & Doa	Semua	Panduan akhlak santri: berwudhu sebelum menyentuh mushaf, membaca taawudz dan basmalah, serta doa pembuka belajar agar ilmu berkah.	Al-Qur'an adalah kalamullah (firman Allah) yang suci. Sebelum kita membukanya, ada adab-adab mulia yang harus kita jaga:\n\n1. **Berwudhu & Bersuci:** Memastikan badan, pakaian, dan tempat belajar bersih dari hadats dan najis.\n2. **Duduk yang Rapi & Sopan:** Menghadap kiblat dengan penuh takzim di hadapan ustadz/ustadzah.\n3. **Membaca Ta'awudz & Basmalah:** Memohon perlindungan Allah dari godaan setan yang terkutuk.\n4. **Menyimak dengan Khusyuk:** Tidak bercanda atau bersuara keras yang mengganggu teman lain.\n5. **Berdoa Sebelum Belajar:**\n\nرَبِّ زِدْنِي عِلْمًا وَارْزُقْنِي فَهْمًا\n*"Robbi zidnii 'ilman warzuqnii fahman"*\n(Ya Allah, tambahkanlah kepadaku ilmu dan berilah aku pemahaman yang baik).\n\nSemoga adik-adik menjadi anak yang sholeh, berbakti kepada orang tua, dan cinta Al-Qur'an!	article	\N	\N	bx-heart	rose	90	t	2026-10-22 03:36:20	2026-10-22 03:46:21	0	\N	f	t	\N	\N	0
4	Kisah Menakjubkan Nabi Yunus AS & Doa di Dalam Perut Ikan Paus	Kisah Islami	Semua	Belajar kesabaran, taubat, dan mukjizat pertolongan Allah SWT ketika Nabi Yunus AS diselamatkan dari kegelapan samudra dan perut ikan nun.	Nabi Yunus AS diutus oleh Allah SWT kepada kaum Ninawa untuk mengajak mereka menyembah Allah semata.\n\nNamun kaumnya keras kepala, hingga Nabi Yunus AS berlayar menaiki kapal. Di tengah laut, terjadi badai dahsyat. Atas kehendak Allah, Nabi Yunus AS melompat ke laut dan seketika ditelan oleh ikan paus besar (ikan Nun).\n\nDi dalam kegelapan perut ikan, kegelapan malam, dan kegelapan lautan, Nabi Yunus AS tidak putus asa. Beliau terus bertasbih dan berdoa kepada Allah:\n\nلَا إِلَٰهَ إِلَّا أَنْتَ سُبْحَانَكَ إِنِّي كُنْتُ مِنَ الظَّالِمِينَ\n*"Laa ilaaha illaa anta subhaanaka innii kuntu minadh-dhoolimiin"*\n(Tidak ada Tuhan selain Engkau. Maha Suci Engkau, sungguh aku termasuk orang-orang yang zalim).\n\nAllah mendengar doa tulus beliau! Ikan paus tersebut memuntahkan Nabi Yunus AS ke tepi pantai dengan selamat. Kisah ini mengajarkan kita untuk selalu berdzikir dan memohon pertolongan kepada Allah saat menghadapi kesulitan.	article	\N	\N	bxs-compass	gold	113	t	2026-10-22 03:36:20	2026-10-22 03:44:49	0	\N	f	t	\N	\N	0
6	Bank Soal Ujian Semester TPQ & Kunci Jawaban	Bank Soal & Ujian	Tahsin	Kumpulan 100+ soal evaluasi semester tajwid, makharijul huruf, hafalan surat pendek juz 30, dan adab islami lengkap kunci jawaban.	Bank soal ujian semester untuk santri TPQ Mushalla Al-Muttaqin dengan pembahasan lengkap.	pdf	learning_files/modul_tpq_sample.pdf	\N	bx-book-open	emerald	0	t	2026-12-12 16:21:59	2026-12-12 16:21:59	35000	15000	t	t	\N	24	0
7	Buku Panduan Tajwid Tartil Cepat & Praktis	Buku Iqro & Tajwid	TPA	Panduan praktis hukum nun mati, mim mati, mad, dan makharijul huruf bergambar untuk pemula dan santri cilik.	Buku tajwid metode tartil praktis resmi TPQ Mushalla Al-Muttaqin.	pdf	learning_files/modul_tpq_sample.pdf	\N	bx-book-open	gold	0	t	2026-12-12 16:21:59	2026-12-12 16:21:59	25000	10000	t	t	\N	32	0
8	Modul Mutaba'ah Tahfidz Juz 30 & Hadits Pilihan	Modul Panduan Santri	Tahfidz	Buku panduan setoran hafalan harian, tabel mutaba'ah juz 'amma, dan 20 hadits adab & akhlak mulia.	Modul mutaba'ah santri tahfidz TPQ Mushalla Al-Muttaqin.	pdf	learning_files/modul_tpq_sample.pdf	\N	bx-book-open	cyan	0	t	2026-12-12 16:21:59	2026-12-12 16:21:59	30000	12500	t	t	\N	20	0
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
6	2026_10_21_000001_add_role_and_student_id_to_users_table	2
7	2026_10_21_000002_create_grades_and_attendances_tables	2
8	2026_10_22_000001_add_photo_to_students_table	3
9	2026_10_22_000002_create_learning_materials_and_quizzes_tables	4
10	2026_10_22_000003_add_tpa_subjects_to_grades_table	5
11	2026_10_22_000004_add_publication_and_behavior_to_grades_table	6
12	2026_10_22_050053_create_daily_attendances_table	7
13	2026_10_22_145615_create_spp_payments_table	8
14	2026_10_22_153255_create_cash_transactions_table	9
15	2026_10_22_162500_add_avatar_to_users_table	10
16	2026_10_23_095413_make_capaian_hafalan_nullable_in_grades_table	11
17	2026_10_23_113329_add_performance_indexes_to_core_tables	11
18	2026_10_23_150000_create_articles_table	11
19	2026_11_30_160000_add_commercial_fields_and_orders_to_learning_materials	11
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
1	1	Berapa jumlah total huruf hijaiyah pokok dalam membaca Al-Qur'an?	ا ب ت ث ج ح خ ... ي	Alhamdulillah tepat! Jumlah huruf hijaiyah pokok ada 28 huruf (atau 29 termasuk hamzah terpisah/lam alif).	20 Huruf	28 Huruf	35 Huruf	15 Huruf	B	25	1	2026-10-22 03:36:20	2026-10-22 03:36:20
2	1	Huruf apakah ini yang memiliki 1 titik di bawah?	ب	Benar sekali! Huruf "Ba" (ب) memiliki bentuk mangkuk dengan satu titik di bawahnya.	Huruf Ta (ت)	Huruf Nun (ن)	Huruf Ba (ب)	Huruf Tsa (ث)	C	25	2	2026-10-22 03:36:20	2026-10-22 03:36:20
3	1	Tanda baca garis satu di atas huruf yang menghasilkan bunyi vokal "A" disebut tanda baca...	َ  (Contoh: بَ = BA)	Hebat! Tanda baca di atas berbunyi "A" dinamakan Harakat Fathah.	Kasrah (bunyi I)	Fathah (bunyi A)	Dhammah (bunyi U)	Sukun (mati)	B	25	3	2026-10-22 03:36:20	2026-10-22 03:36:20
4	1	Huruf manakah di bawah ini yang dibaca dari dua bibir yang merapat (Asy-Syafatain)?	مَ - بَ	Masya Allah luar biasa! Huruf Mim (م) dan Ba (ب) keluar dari pertemuan dua bibir.	Huruf Mim (م) dan Ba (ب)	Huruf Kaf (ك) dan Qof (ق)	Huruf 'Ain (ع) dan Ha (ح)	Huruf Dal (د) dan Dzal (ذ)	A	25	4	2026-10-22 03:36:20	2026-10-22 03:36:20
5	2	Secara bahasa, arti dari kata "Idzhar" adalah...	إِظْهَارْ	Benar! Idzhar artinya jelas atau terang, dibaca tanpa dengung.	Samar-samar	Membalik / Mengganti	Jelas / Terang	Memasukkan	C	25	1	2026-10-22 03:36:20	2026-10-22 03:36:20
6	2	Huruf Idgham Bighunnah (memasukkan dengan mendengung) terangkum dalam kata...	ي - ن - م - و	Tepat sekali! Huruf Idgham Bighunnah ada 4 huruf yang disingkat "YANMU" (ي-ن-م-و).	YANMU (ي - ن - م - و)	LAMRA (ل - ر)	BA (ب)	QUTHBU JADIN (ق - ط - ب - ج - د)	A	25	2	2026-10-22 03:36:20	2026-10-22 03:36:20
7	2	Jika Nun Mati (نْ) bertemu dengan huruf Ba (ب), maka hukum bacaannya adalah...	مِنْ بَعْدِ  ->  MIM-BA'DI	Masya Allah pintar! Hukumnya adalah Iqlab, di mana bunyi "N" berubah menjadi bunyi "M" samar.	Ikhfa	Idzhar	Iqlab	Qalqalah	C	25	3	2026-10-22 03:36:20	2026-10-22 03:36:20
8	2	Berapa jumlah huruf Ikhfa Haqiqi dalam ilmu tajwid?	ت ث ج د ذ ز س ش ص ض ط ظ ف ق ك	Alhamdulillah benar! Huruf Ikhfa Haqiqi berjumlah 15 huruf.	6 Huruf	4 Huruf	15 Huruf	28 Huruf	C	25	4	2026-10-22 03:36:20	2026-10-22 03:36:20
9	3	Apa yang sebaiknya kita lakukan sebelum menyentuh dan membaca mushaf Al-Qur'an?	لَا يَمَسُّهُ إِلَّا الْمُطَهَّرُونَ	Benar sekali! Sebaiknya kita berwudhu dan memastikan diri dalam keadaan suci dan bersih.	Langsung membaca sambil makan	Berwudhu terlebih dahulu	Bermain telepon genggam	Berlari-lari di mushalla	B	25	1	2026-10-22 03:36:20	2026-10-22 03:36:20
10	3	Lafadz "A'udzu billahi minasy-syaithonir-rojiim" disebut dengan bacaan...	أَعُوذُ بِاللَّهِ مِنَ الشَّيْطَانِ الرَّجِيمِ	Tepat! Bacaan tersebut disebut Ta'awudz (atau Isti'adzah) untuk memohon perlindungan kepada Allah dari setan.	Hamdalah	Basmalah	Ta'awudz	Takbir	C	25	2	2026-10-22 03:36:20	2026-10-22 03:36:20
11	3	Arti dari doa "Robbi zidnii 'ilman" adalah...	رَبِّ زِدْنِي عِلْمًا	Hebat! Artinya: Ya Tuhanku, tambahkanlah kepadaku ilmu pengetahuan.	Ya Allah, berilah aku mainan	Ya Allah, tambahkanlah ilmuku	Ya Allah, cepatkanlah waktu pulang	Ya Allah, ampunilah dosaku saja	B	25	3	2026-10-22 03:36:20	2026-10-22 03:36:20
12	3	Bagaimana sikap yang baik saat teman sedang setoran hafalan di hadapan Ustadz?	وَإِذَا قُرِئَ الْقُرْآنُ فَاسْتَمِعُوا لَهُ وَأَنصِتُوا	Alhamdulillah tepat! Mendengarkan dan tenang adalah adab mulia santri TPQ Mushalla Al-Muttaqin.	Mengajak teman lain mengobrol	Tenang, mendengarkan, atau menyimak Al-Qur'an sendiri	Bercanda dan tertawa keras	Keluar masuk mushalla tanpa izin	B	25	4	2026-10-22 03:36:20	2026-10-22 03:36:20
13	4	Hewan apakah yang menelan Nabi Yunus AS atas perintah Allah SWT?	فَالْتَقَمَهُ الْحُوتُ وَهُوَ مُلِيمٌ	Benar sekali! Nabi Yunus AS ditelan oleh ikan besar (ikan paus / ikan Nun) tanpa terluka sedikitpun.	Ikan Hiu	Ikan Paus (Ikan Nun)	Burung Garuda	Buaya Laut	B	25	1	2026-10-22 03:36:20	2026-10-22 03:36:20
14	4	Apa yang dilakukan Nabi Yunus AS selama berada di dalam perut ikan paus?	لَا إِلَٰهَ إِلَّا أَنْتَ سُبْحَانَكَ...	Masya Allah tepat! Nabi Yunus AS senantiasa bertasbih, memohon ampun, dan berdoa kepada Allah SWT.	Tidur pulas	Menangis tanpa berdoa	Bertasbih dan memohon ampun kepada Allah	Marah-marah kepada ikan	C	25	2	2026-10-22 03:36:20	2026-10-22 03:36:20
15	4	Doa Nabi Yunus AS yang sangat mustajab diawali dengan kalimat...	لَا إِلَٰهَ إِلَّا أَنْتَ سُبْحَانَكَ	Hebat! Kalimat awalnya adalah "Laa ilaaha illaa anta subhaanaka".	Alhamdulillahi rabbil 'aalamiin	Laa ilaaha illaa anta subhaanaka	Astaghfirullahal 'adziim	Subhaanallah wal hamdulillah	B	25	3	2026-10-22 03:36:20	2026-10-22 03:36:20
16	4	Pelajaran terpenting yang dapat kita petik dari kisah Nabi Yunus AS adalah...	إِنَّ مَعَ الْعُسْرِ يُسْرًا	Alhamdulillah benar! Kita harus selalu bersabar, bertaubat, dan yakin akan pertolongan Allah SWT di mana pun berada.	Selalu bersabar dan berdoa memohon pertolongan Allah	Tidak boleh naik perahu	Menghindari laut	Boleh marah saat menghadapi masalah	A	25	4	2026-10-22 03:36:20	2026-10-22 03:36:20
\.


--
-- Data for Name: quizzes; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.quizzes (id, learning_material_id, title, description, level, reward_stars, is_active, created_at, updated_at) FROM stdin;
1	1	Kuis Ceria Hijaiyah: Tebak Huruf & Bunyinya ⭐	Ayo jawab 4 pertanyaan seru seputar huruf hijaiyah dan kumpulkan 3 Bintang Prestasimu!	TPA	3	t	2026-10-22 03:36:20	2026-10-22 03:36:20
2	2	Tantangan Tajwid Cilik: Nun Mati & Tanwin ⭐	Uji pemahaman tajwidmu dan raih predikat Santri Mumtaz berhadiah bintang!	Tahsin	3	t	2026-10-22 03:36:20	2026-10-22 03:36:20
3	3	Kuis Adab Santri Sholeh & Sholehah ⭐	Buktikan bahwa kamu adalah santri berakhlak mulia dan kumpulkan bintang ceriamu!	Semua	3	t	2026-10-22 03:36:20	2026-10-22 03:36:20
4	4	Kuis Kisah Nabi Yunus AS & Ikan Nun ⭐	Jawab 4 soal seru tentang petualangan dan mukjizat Nabi Yunus AS!	Semua	3	t	2026-10-22 03:36:20	2026-10-22 03:36:20
5	5	Kuis Ceria: Mengenal Kisah Lahir nya Nabi Muhammad SAW	Ayo selesaikan kuis ini untuk menguji pemahaman materi Mengenal Kisah Lahir nya Nabi Muhammad SAW dan raih bintang!	Semua	3	t	2026-10-22 03:55:20	2026-10-22 03:55:20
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
1	5	SPP-202610-0005-A0D0	10	2026	15000	Lunas	2026-10-22	Tunai	Admin TPQ	Pembayaran SPP tunai awal percontohan	2026-10-22 15:04:03	2026-10-22 15:04:03
2	9	SPP-202610-0009-98A4	10	2026	15000	Lunas	2026-10-22	Tunai	Ustadz Admin TPQ	\N	2026-10-22 15:12:32	2026-10-22 15:12:32
3	10	SPP-202610-0010-958C	10	2026	15000	Lunas	2026-10-22	Tunai	Ustadz Admin TPQ	\N	2026-10-22 16:17:17	2026-10-22 16:17:17
\.


--
-- Data for Name: student_quiz_attempts; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.student_quiz_attempts (id, student_id, quiz_id, score, stars_earned, correct_answers, total_questions, completed_at, created_at, updated_at) FROM stdin;
1	23	4	100	3	4	4	2026-10-22 03:44:49	2026-10-22 03:44:49	2026-10-22 03:44:49
2	23	3	100	3	4	4	2026-10-22 03:46:21	2026-10-22 03:46:21	2026-10-22 03:46:21
\.


--
-- Data for Name: students; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.students (id, nis, name, gender, birthdate, join_date, level, class, guardian_name, phone, address, status, created_at, updated_at, photo) FROM stdin;
5	TPQ-003	Muhammad Rizky	Laki-laki	2013-09-08	2022-10-20	Tahfidz	A2	Bapak Rudi	081377788899	Jl. Dahlia No. 12, Kuningan	Aktif	2026-10-21 08:29:26	2026-10-21 08:29:26	\N
6	TPQ-004	Nadia Aulia	Perempuan	2016-02-16	2024-01-05	Tahsin	C1	Ibu Rina	081222333444	Jl. Anggrek No. 5, Bandung	Aktif	2026-10-21 08:29:26	2026-10-21 08:29:26	\N
7	TPQ-005	Riza Pratama	Laki-laki	2012-12-31	2022-08-18	Tahfidz	A1	Bapak Ahmad	081566677788	Jl. Cendrawasih No. 9, Bekasi	Aktif	2026-10-21 08:29:26	2026-10-21 08:29:26	\N
8	TPQ-006	Aisyah Rahma	Perempuan	2014-03-27	2023-09-09	TPA	B2	Ibu Yuni	081533344455	Jl. Flamboyan No. 7, Tasikmalaya	Aktif	2026-10-21 08:29:26	2026-10-21 08:29:26	\N
9	TPQ-2024-001	Muhammad Al-Fatih Pratama	Laki-laki	2015-04-12	2023-01-10	Tahfidz	Kelas Ali bin Abi Thalib	H. Hendra Wijaya	081234567890	Jl. Kebon Jeruk No. 14, Jakarta Barat	Aktif	2026-10-21 08:33:29	2026-10-21 08:33:29	\N
11	TPQ-2024-003	Ibrahim Khalilurrahman	Laki-laki	2014-11-09	2022-07-20	Tahfidz	Kelas Umar bin Khattab	Bapak Rudi Santoso	081388990011	Jl. Melati Putih No. 22	Aktif	2026-10-21 08:33:29	2026-10-21 08:33:29	\N
12	TPQ-2024-004	Khadijah Nayla Azzahra	Perempuan	2017-02-18	2024-01-05	TPA	Kelas Abu Bakar Ash-Shiddiq	dr. Ridwan Hakim	082155667788	Jl. Boulevard Hijau No. 88	Aktif	2026-10-21 08:33:29	2026-10-21 08:33:29	\N
13	TPQ-2024-005	Zaid bin Tsabit Firdaus	Laki-laki	2013-09-30	2022-01-12	Tahfidz	Kelas Utsman bin Affan	Ustadz Ahmad Fauzi	085712349988	Jl. Damai Sejahtera No. 5	Aktif	2026-10-21 08:33:29	2026-10-21 08:33:29	\N
14	TPQ-2024-006	Maryam Salsabila	Perempuan	2018-05-14	2024-02-01	TPA	Kelas Abu Bakar Ash-Shiddiq	Ibu Nurhayati	087899001122	Jl. Mawar Melingkar No. 11	Aktif	2026-10-21 08:33:29	2026-10-21 08:33:29	\N
15	TPQ-2024-007	Rayhan Bilal Mahendra	Laki-laki	2015-12-03	2023-06-20	Tahsin	Kelas Ali bin Abi Thalib	Bapak Surya Dharma	081233445566	Jl. Dahlia Raya No. 19	Aktif	2026-10-21 08:33:29	2026-10-21 08:33:29	\N
16	TPQ-2024-008	Fatima Az-Zahra Siregar	Perempuan	2016-01-22	2023-08-10	Tahfidz	Kelas Fatimah Az-Zahra	Bapak Faisal Siregar	081377889900	Jl. Flamboyan Timur No. 34	Aktif	2026-10-21 08:33:29	2026-10-21 08:33:29	\N
17	TPQ-2024-009	Hamzah Asadullah	Laki-laki	2017-07-07	2024-03-01	TPA	Kelas Umar bin Khattab	Bapak Gunawan	085211223344	Perum Griya Asri No. 12B	Aktif	2026-10-21 08:33:29	2026-10-21 08:33:29	\N
18	TPQ-2024-010	Safiyyah Qurrata A'yun	Perempuan	2015-10-10	2023-04-18	Tahsin	Kelas Fatimah Az-Zahra	Ibu Ratna Dewi	081822334455	Jl. Cempaka Putih No. 45	Aktif	2026-10-21 08:33:29	2026-10-21 08:33:29	\N
19	TPQ-2024-011	Salman Al-Farisi	Laki-laki	2014-06-19	2022-09-01	Tahfidz	Kelas Utsman bin Affan	Bapak Lukman Hakim	081900112233	Jl. KH Ahmad Dahlan No. 10	Aktif	2026-10-21 08:33:29	2026-10-21 08:33:29	\N
20	TPQ-2024-012	Hafshah Binti Umar	Perempuan	2016-12-05	2023-11-12	TPA	Kelas Abu Bakar Ash-Shiddiq	Bapak Danang Prasetyo	082233445577	Jl. Kenanga Asri No. 16	Aktif	2026-10-21 08:33:29	2026-10-21 08:33:29	\N
21	TPQ-2026-021	Fathurrahman Al-Ayyubi	Laki-laki	\N	2026-10-21	Tahfidz	Kelas Baru (Tahfidz)	Bapak Salman Al-Ayyubi	081299887766	\N	Aktif	2026-10-21 09:47:14	2026-10-21 09:47:14	\N
22	TPQ-2026-022	Fathurrahman Al-Ayyubi	Laki-laki	\N	2026-10-21	Tahfidz	Kelas Baru (Tahfidz)	Bapak Salman Al-Ayyubi	081299887766	\N	Aktif	2026-10-21 09:47:47	2026-10-21 09:47:47	\N
4	TPQ-002	Siti Nurhayati	Perempuan	2015-11-22	2023-07-14	Tahfidz	Halaqah Khusus Tahfidz	Ibu Laila	081298765432	Jl. Garuda No. 3, Majalengka	Aktif	2026-10-21 08:29:26	2026-10-21 09:47:48	\N
23	TPQ-2026-023	Nofaldi Nanda	Laki-laki	\N	2026-10-22	TPA	Kelas Baru (TPA)	Budi	08219238983	\N	Aktif	2026-10-22 02:03:09	2026-10-22 02:03:09	\N
10	TPQ-2024-002	Aisyah Humaira Putri	Perempuan	2016-08-25	2023-03-15	Tahsin	Kelas Fatimah Az-Zahra	Ibu Siti Aminah	081298765432	Komplek Permata Indah Blok C3 No. 7	Aktif	2026-10-21 08:33:29	2026-10-22 02:54:06	students/qsbOc7NEH4IAW5LJDhVcfeBsdCnDmIPovDwvKSon.jpg
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role, student_id, avatar) FROM stdin;
2	Ustadz Baru	ustadz.1792574838@tpq-bks.sch.id	\N	$2y$12$/c7pw0Edrs5FrNmJoCZjyODnikEXrPxVvowELN/.afUWyW12m9O1G	\N	2026-10-21 09:27:19	2026-10-21 09:27:19	santri	\N	\N
4	Fathurrahman Al-Ayyubi	santribaru1792576034@tpq-bks.sch.id	\N	$2y$12$Ecl0WdXIHESCtaa9.c8ElOk0ezlZgWzj8ylOnlfOKCIXEaLmRVum6	\N	2026-10-21 09:47:14	2026-10-21 09:47:14	santri	21	\N
5	Fathurrahman Al-Ayyubi	santribaru1792576067@tpq-bks.sch.id	\N	$2y$12$1JMAI0bR5OjqX4OHmyTx7ewFN5zAm/2dnofsZ4RZQce6BarLpJxpG	\N	2026-10-21 09:47:47	2026-10-21 09:47:47	santri	22	\N
6	Nofaldi Nanda	naldo2@gmail.com	\N	$2y$12$QAfzJy4Zho99FPJlgLcdT.mKFYUeGRbu4k8wvlNsmBZk8sfquF37i	\N	2026-10-22 02:03:09	2026-10-22 02:03:09	santri	23	\N
3	Muhammad Rizky	santri@tpq-bks.sch.id	\N	$2y$12$PwuZbzWL7O5U4lwatizDMOsHyFDbiI9meiERbJkxQsPj5CxTMRL2e	\N	2026-10-21 09:34:02	2026-10-22 04:10:40	santri	5	\N
1	Trio Naldo	admin@tpq-bks.sch.id	\N	$2y$12$yC.Xx1IvmleNBQX.CBcWxufrtDiiJ5J6nNQs2HI0S5zBWfGdFe1kC	\N	2026-10-21 09:14:03	2026-10-22 16:32:09	admin	\N	\N
\.


--
-- Name: articles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.articles_id_seq', 4, true);


--
-- Name: attendances_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.attendances_id_seq', 31, true);


--
-- Name: cash_transactions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.cash_transactions_id_seq', 1, true);


--
-- Name: daily_attendances_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.daily_attendances_id_seq', 6, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: grades_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.grades_id_seq', 25, true);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: learning_materials_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.learning_materials_id_seq', 8, true);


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

SELECT pg_catalog.setval('public.quiz_questions_id_seq', 16, true);


--
-- Name: quizzes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.quizzes_id_seq', 5, true);


--
-- Name: spp_payments_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.spp_payments_id_seq', 3, true);


--
-- Name: student_quiz_attempts_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.student_quiz_attempts_id_seq', 4, true);


--
-- Name: students_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.students_id_seq', 28, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_seq', 11, true);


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

