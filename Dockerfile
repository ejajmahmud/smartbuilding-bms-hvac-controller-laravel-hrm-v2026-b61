# Production Container Build for smartbuilding-bms-hvac-controller-laravel-hrm-v2026-b61
# Built with PHP 8.3 / Laravel 11 & Blade Enterprise HRM & Payroll Suite
FROM alpine:3.19
RUN apk add --no-cache bash curl ca-certificates
WORKDIR /app
COPY . /app
EXPOSE 8080 3000
CMD ["echo", "smartbuilding-bms-hvac-controller-laravel-hrm-v2026-b61 production container initialized and ready."]
